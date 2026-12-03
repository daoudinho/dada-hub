<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Coach\Models\Conversation;
use App\Modules\Coach\Models\Equipment;
use App\Modules\Coach\Models\Exercise;
use App\Modules\Coach\Models\PlannedWorkout;
use App\Modules\Coach\Models\Proposal;
use App\Modules\Coach\Models\SyncAccount;
use App\Modules\Coach\Models\Workout;
use App\Modules\Coach\Services\AthleteContext;
use App\Modules\Coach\Services\CoachTools;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CoachFitnessPlanTest extends TestCase
{
    use RefreshDatabase;

    private const UUID = '7d1f3c2a-5b6e-4f80-9a1b-2c3d4e5f6a7b';

    private User $athlete;

    private Exercise $pulldown;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-11-30 10:00');
        $this->athlete = User::factory()->withModules('coach')->withFeatures(['coach' => ['running', 'fitness']])->create();
        $machine = Equipment::factory()->for($this->athlete)->create(['name' => 'Poulie haute']);
        $this->pulldown = Exercise::factory()->for($this->athlete)->create(['name' => 'Tirage vertical', 'equipment_id' => $machine->id, 'muscles' => ['back']]);
    }

    public function test_accepted_workouts_go_to_the_calendar_with_their_placement_tips(): void
    {
        $conversation = Conversation::factory()->for($this->athlete)->create();
        app(CoachTools::class)->run($this->athlete, $conversation, 'propose_workouts', ['reason' => 'Renforcer le dos.', 'workouts' => [[
            'date' => '2026-12-02',
            'title' => 'Haut du corps',
            'notes' => '10 min de rameur pour s\'échauffer.',
            'exercises' => [['exercise_id' => $this->pulldown->id, 'sets' => 3, 'reps' => 10, 'load_kg' => 40, 'rest_seconds' => 90, 'tips' => ['Coudes vers les hanches', 'Buste légèrement incliné']]],
        ]]]);
        $proposal = Proposal::sole();

        $this->actingAs($this->athlete)->get(route('coach.chat.show', $conversation))
            ->assertSee('Séances de fitness proposées')
            ->assertSee('Tirage vertical · 3×10 à 40 kg · 1 min 30 de repos');
        $this->assertDatabaseCount('coach_planned_workouts', 0);

        $this->actingAs($this->athlete)->post(route('coach.proposals.accept', $proposal))->assertSessionHas('status', 'Séances de fitness ajoutées au calendrier et dans l\'app Dada Sync.');

        $planned = PlannedWorkout::ownedBy($this->athlete)->sole();
        $this->assertSame(['2026-12-02', 'Haut du corps', 'planned'], [$planned->scheduled_on->toDateString(), $planned->title, $planned->status]);
        $this->assertSame(['Coudes vers les hanches', 'Buste légèrement incliné'], $this->pulldown->fresh()->tips);
        $this->actingAs($this->athlete)->get(route('coach.running.calendar'))
            ->assertSeeInOrder(['Haut du corps', 'Salle · 1 exercice', '10 min de rameur', 'Tirage vertical', 'Poulie haute', '3×10 à 40 kg', 'Coudes vers les hanches'], false);
    }

    public function test_coach_cannot_plan_an_exercise_outside_the_catalogue_or_without_reps(): void
    {
        $other = Exercise::factory()->create();
        $done = PlannedWorkout::factory()->for($this->athlete)->create(['status' => 'done']);

        try {
            app(CoachTools::class)->run($this->athlete, Conversation::factory()->for($this->athlete)->create(), 'propose_workouts', ['reason' => 'Dos', 'workouts' => [[
                'date' => '2026-12-02',
                'title' => 'Dos',
                'exercises' => [['exercise_id' => $other->id, 'sets' => 3, 'reps' => 10], ['exercise_id' => $this->pulldown->id, 'sets' => 3]],
            ]]]);
            $this->fail('La proposition aurait dû être refusée.');
        } catch (ValidationException $e) {
            $this->assertStringContainsString('#'.$other->id.' n\'est pas dans son catalogue (propose_exercises d\'abord) ; Tirage vertical : indique les répétitions', $e->getMessage());
        }

        $this->expectExceptionMessage('Séances de fitness introuvables ou déjà faites : #'.$done->id);
        app(CoachTools::class)->run($this->athlete, Conversation::factory()->for($this->athlete)->create(), 'propose_workouts', ['reason' => 'Retrait', 'remove' => [$done->id]]);
    }

    public function test_accepting_a_removal_deletes_only_a_workout_still_planned(): void
    {
        $planned = PlannedWorkout::factory()->for($this->athlete)->withItem($this->pulldown)->create();
        $proposal = new Proposal(['conversation_id' => Conversation::factory()->for($this->athlete)->create()->id, 'kind' => 'workouts', 'reason' => 'Repos', 'payload' => ['workouts' => [], 'remove' => [$planned->id]], 'status' => 'pending']);
        $proposal->user()->associate($this->athlete)->save();

        $this->actingAs($this->athlete)->post(route('coach.proposals.accept', $proposal));

        $this->assertModelMissing($planned);
    }

    public function test_calendar_shows_fitness_only_to_accounts_with_fitness(): void
    {
        $runner = User::factory()->withModules('coach')->withFeatures(['coach' => ['running']])->create();
        PlannedWorkout::factory()->for($runner)->create(['title' => 'Séance cachée']);
        Workout::factory()->for($this->athlete)->create(['performed_on' => '2026-11-30', 'total_load_kg' => 2500]);

        $this->actingAs($runner)->get(route('coach.running.calendar'))->assertOk()->assertDontSee('Séance cachée');
        $this->actingAs($this->athlete)->get(route('coach.running.calendar'))->assertSee('Séance de salle')->assertSee('2 500 kg');
    }

    public function test_cancelling_a_planned_workout_opens_a_cancellation_talk_the_coach_understands(): void
    {
        $planned = PlannedWorkout::factory()->for($this->athlete)->withItem($this->pulldown)->create(['scheduled_on' => '2026-12-01', 'title' => 'Haut du corps']);

        $this->actingAs($this->athlete)->get(route('coach.running.calendar'))->assertSee(route('coach.fitness.planned.cancel', $planned), false);
        $this->actingAs($this->athlete)->post(route('coach.fitness.planned.cancel', $planned), ['reason' => 'Épaule douloureuse'])->assertSessionHasNoErrors();

        $this->assertSame(['cancelled', 'Épaule douloureuse'], [$planned->fresh()->status, $planned->fresh()->cancel_reason]);
        $conversation = Conversation::sole();
        $this->assertSame(['cancellation', 'pending', $planned->id], [$conversation->kind, $conversation->status, $conversation->planned_workout_id]);
        $this->assertStringContainsString('Séance de fitness annulée : mar. 01/12 · Haut du corps : Tirage vertical 3×10', app(AthleteContext::class)->build($this->athlete, $conversation));
        $this->actingAs($this->athlete)->get(route('coach.running.calendar'))->assertSee('« Épaule douloureuse »', false)
            ->assertDontSee(route('coach.fitness.planned.cancel', $planned), false);
        $this->actingAs($this->athlete)->get('/coach')->assertSee('Retour sur une séance annulée');

        $this->actingAs($this->athlete)->post(route('coach.fitness.planned.cancel', $planned))->assertStatus(422);
        $stranger = User::factory()->withModules('coach')->withFeatures(['coach' => ['fitness']])->create();
        $this->actingAs($stranger)->post(route('coach.fitness.planned.cancel', PlannedWorkout::factory()->for($this->athlete)->create()))->assertNotFound();
    }

    public function test_only_cancelling_today_s_planned_workout_shows_the_motivation_video_first(): void
    {
        $today = PlannedWorkout::factory()->for($this->athlete)->create(['scheduled_on' => '2026-11-30']);
        $tomorrow = PlannedWorkout::factory()->for($this->athlete)->create(['scheduled_on' => '2026-12-01']);

        $this->actingAs($this->athlete)->get(route('coach.running.calendar'))
            ->assertSee('seances-prevues/'.$today->id.'/annuler" class="form" style="margin-top:12px" data-motivation', false)
            ->assertDontSee('seances-prevues/'.$tomorrow->id.'/annuler" class="form" style="margin-top:12px" data-motivation', false);
    }

    public function test_app_downloads_planned_workouts_with_tips_and_last_performance(): void
    {
        $this->pulldown->update(['notes' => 'Cuisses calées sous les boudins.', 'tips' => ['Coudes vers les hanches']]);
        $this->actingAs($this->athlete)->post('/coach/fitness/seances', [
            'performed_on' => '2026-11-24',
            'entries' => [['exercise_id' => $this->pulldown->id, 'sets' => 3, 'reps' => 10, 'load_kg' => '35']],
        ]);
        $planned = PlannedWorkout::factory()->for($this->athlete)->withItem($this->pulldown)->create(['scheduled_on' => '2026-12-01']);
        PlannedWorkout::factory()->for($this->athlete)->create(['scheduled_on' => '2026-11-29', 'status' => 'done']);
        PlannedWorkout::factory()->for($this->athlete)->create(['scheduled_on' => '2027-01-15']);

        $this->getJson(route('coach.sync.api.fitness'), $this->headers())
            ->assertOk()
            ->assertJsonCount(1, 'planned')
            ->assertJsonPath('planned.0.id', $planned->id)
            ->assertJsonPath('planned.0.exercises.0', [
                'exercise_id' => $this->pulldown->id, 'name' => 'Tirage vertical', 'equipment' => 'Poulie haute', 'measure' => 'load_reps', 'unilateral' => false,
                'setup' => 'Cuisses calées sous les boudins.', 'tips' => ['Coudes vers les hanches'], 'last' => '3×10 à 35 kg le 24/11',
                'sets' => 3, 'reps' => 10, 'load_kg' => 40, 'duration_seconds' => null, 'rest_seconds' => 90, 'target' => '3×10 à 40 kg', 'session_notes' => null,
            ])
            ->assertJsonPath('catalog.0.name', 'Tirage vertical');
    }

    public function test_workout_sent_by_the_app_is_recorded_once_and_completes_the_planned_workout(): void
    {
        $planned = PlannedWorkout::factory()->for($this->athlete)->withItem($this->pulldown)->create();
        $payload = ['workouts' => [[
            'uuid' => self::UUID,
            'planned_workout_id' => $planned->id,
            'performed_on' => '2026-11-30',
            'duration_minutes' => 48,
            'rpe' => 7,
            'sets' => [
                ['exercise_id' => $this->pulldown->id, 'reps' => 10, 'load_kg' => 40],
                ['exercise_id' => $this->pulldown->id, 'reps' => 8, 'load_kg' => 42.5],
            ],
        ]]];

        $this->postJson(route('coach.sync.api.fitness.workouts'), $payload, $this->headers())->assertOk()->assertJson(['received' => 1, 'created' => 1]);
        $this->postJson(route('coach.sync.api.fitness.workouts'), $payload, $this->headers())->assertOk()->assertJson(['received' => 1, 'created' => 0])
            ->assertJsonPath('workouts.0.status', 'duplicate');

        $workout = Workout::ownedBy($this->athlete)->sole();
        $this->assertSame(['dada_sync', 740, 2], [$workout->source, $workout->total_load_kg, $workout->sets()->count()]);
        $this->assertSame(['done', $workout->id], [$planned->fresh()->status, $planned->fresh()->workout_id]);
    }

    public function test_app_fitness_api_is_reserved_to_accounts_with_fitness_and_their_own_catalogue(): void
    {
        $runner = User::factory()->withModules('coach')->withFeatures(['coach' => ['running']])->create();
        $this->getJson(route('coach.sync.api.fitness'), ['Authorization' => 'Bearer '.SyncAccount::issue($runner)])->assertForbidden();

        $foreign = Exercise::factory()->create();
        $this->postJson(route('coach.sync.api.fitness.workouts'), ['workouts' => [[
            'uuid' => self::UUID, 'performed_on' => '2026-11-30', 'sets' => [['exercise_id' => $foreign->id, 'reps' => 10]],
        ]]], $this->headers())->assertUnprocessable();
        $this->assertDatabaseCount('coach_workouts', 0);
    }

    public function test_web_form_prefilled_from_a_planned_workout_marks_it_done(): void
    {
        $planned = PlannedWorkout::factory()->for($this->athlete)->withItem($this->pulldown)->create(['title' => 'Haut du corps']);

        $this->actingAs($this->athlete)->get(route('coach.fitness.workouts.create', ['prevue' => $planned->id]))
            ->assertSee('Haut du corps')
            ->assertSee('name="planned_workout_id" value="'.$planned->id.'"', false)
            ->assertSee('name="entries[0][reps]" min="1" max="500" value="10"', false);

        $this->actingAs($this->athlete)->post(route('coach.fitness.workouts.store'), [
            'performed_on' => '2026-11-30',
            'planned_workout_id' => $planned->id,
            'entries' => [['exercise_id' => $this->pulldown->id, 'sets' => 3, 'reps' => 10, 'load_kg' => '40']],
        ])->assertSessionHasNoErrors();

        $this->assertSame('done', $planned->fresh()->status);
    }

    public function test_placement_tips_are_edited_one_per_line_in_the_gym(): void
    {
        $this->actingAs($this->athlete)->put(route('coach.fitness.exercises.update', $this->pulldown), [
            'name' => 'Tirage vertical', 'measure' => 'load_reps', 'muscles' => ['back'], 'tips_text' => "Coudes vers les hanches\r\n\r\n  Poitrine sortie ",
        ])->assertSessionHasNoErrors();

        $this->assertSame(['Coudes vers les hanches', 'Poitrine sortie'], $this->pulldown->fresh()->tips);
    }

    /**
     * @return array<string, string>
     */
    private function headers(): array
    {
        return ['Authorization' => 'Bearer '.SyncAccount::issue($this->athlete)];
    }
}
