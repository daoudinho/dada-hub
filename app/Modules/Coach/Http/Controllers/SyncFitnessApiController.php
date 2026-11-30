<?php

namespace App\Modules\Coach\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Coach\Models\Exercise;
use App\Modules\Coach\Models\PlannedWorkout;
use App\Modules\Coach\Models\PlannedWorkoutItem;
use App\Modules\Coach\Models\SyncAccount;
use App\Modules\Coach\Models\Workout;
use App\Modules\Coach\Models\WorkoutSet;
use App\Modules\Coach\Services\WorkoutRecorder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Fitness dans l'app Dada Sync (clé personnelle, voir AuthenticateSyncAccount) : l'app télécharge le programme quand elle a du réseau,
 * l'athlète le suit en salle sans connexion, puis envoie chaque séance faite.
 */
class SyncFitnessApiController extends Controller
{
    /** Séances prévues encore à faire envoyées : depuis une semaine (séance décalée) jusqu'à trois semaines. */
    private const PAST_DAYS = 7;

    private const NEXT_DAYS = 21;

    /** Séances au plus par envoi. */
    private const MAX_WORKOUTS = 10;

    /** Séances encore à faire et catalogue d'exercices (pour ajouter un exercice hors programme), avec la dernière performance de chacun. */
    public function program(Request $request): JsonResponse
    {
        $user = $this->account($request)->user;
        abort_unless($user->hasModuleFeature('coach', 'fitness'), 403, 'Le Fitness n\'est pas ouvert à ce compte.');

        $exercises = Exercise::ownedBy($user)->with('equipment')->orderBy('name')->get();
        $last = $this->lastPerformances($exercises);

        $planned = PlannedWorkout::ownedBy($user)->with('items.exercise.equipment')->where('status', 'planned')
            ->whereBetween('scheduled_on', [today()->subDays(self::PAST_DAYS), today()->addDays(self::NEXT_DAYS)])
            ->orderBy('scheduled_on')->orderBy('id')->get();

        return response()->json([
            'generated_at' => now()->toIso8601String(),
            'planned' => $planned->map(fn (PlannedWorkout $workout) => [
                'id' => $workout->id,
                'date' => $workout->scheduled_on->toDateString(),
                'title' => $workout->title,
                'notes' => $workout->notes,
                'exercises' => $workout->items->map(fn (PlannedWorkoutItem $item) => $this->exercise($item->exercise, $last) + [
                    'sets' => $item->sets,
                    'reps' => $item->reps,
                    'load_kg' => $item->load_kg,
                    'duration_seconds' => $item->duration_seconds,
                    'rest_seconds' => $item->rest_seconds,
                    'target' => $item->target(),
                    'session_notes' => $item->notes,
                ])->all(),
            ])->all(),
            'catalog' => $exercises->map(fn (Exercise $exercise) => $this->exercise($exercise, $last))->all(),
        ]);
    }

    /**
     * Séances faites, saisie série par série dans l'app. Une séance déjà reçue (même identifiant de l'app) n'est pas dupliquée ;
     * la séance prévue indiquée passe à « faite ».
     */
    public function workouts(Request $request, WorkoutRecorder $recorder): JsonResponse
    {
        $user = $this->account($request)->user;
        abort_unless($user->hasModuleFeature('coach', 'fitness'), 403, 'Le Fitness n\'est pas ouvert à ce compte.');

        $data = $request->validate([
            'workouts' => ['required', 'array', 'min:1', 'max:'.self::MAX_WORKOUTS],
            'workouts.*.uuid' => ['required', 'uuid'],
            'workouts.*.planned_workout_id' => ['nullable', 'integer'],
            'workouts.*.performed_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:tomorrow'],
            'workouts.*.duration_minutes' => ['nullable', 'integer', 'between:1,300'],
            'workouts.*.rpe' => ['nullable', 'integer', 'between:1,10'],
            'workouts.*.notes' => ['nullable', 'string', 'max:2000'],
            'workouts.*.sets' => ['required', 'array', 'min:1', 'max:150'],
            'workouts.*.sets.*.exercise_id' => ['required', 'integer'],
            'workouts.*.sets.*.reps' => ['nullable', 'integer', 'between:1,500'],
            'workouts.*.sets.*.load_kg' => ['nullable', 'numeric', 'between:0,1000'],
            'workouts.*.sets.*.duration_seconds' => ['nullable', 'integer', 'between:1,3600'],
        ]);

        $results = collect($data['workouts'])->map(function (array $sent) use ($user, $recorder) {
            $existing = Workout::ownedBy($user)->where('client_uuid', $sent['uuid'])->first();
            if ($existing) {
                return ['uuid' => $sent['uuid'], 'id' => $existing->id, 'status' => 'duplicate', 'total_load_kg' => $existing->total_load_kg];
            }

            $workout = $recorder->record($user, [
                'performed_on' => min($sent['performed_on'], today()->toDateString()), // horloge du téléphone un peu en avance
                'duration_minutes' => isset($sent['duration_minutes']) ? max(5, $sent['duration_minutes']) : null,
                'rpe' => $sent['rpe'] ?? null,
                'notes' => $sent['notes'] ?? null,
                'planned_workout_id' => $sent['planned_workout_id'] ?? null,
                'client_uuid' => $sent['uuid'],
                'entries' => $sent['sets'],
            ], 'dada_sync');

            return ['uuid' => $sent['uuid'], 'id' => $workout->id, 'status' => 'created', 'total_load_kg' => $workout->total_load_kg];
        });

        return response()->json([
            'received' => $results->count(),
            'created' => $results->where('status', 'created')->count(),
            'workouts' => $results->values()->all(),
        ]);
    }

    /**
     * Ce que l'app affiche d'un exercice : machine, réglages, consignes de placement, dernière performance.
     *
     * @param  Collection<int, string>  $last
     * @return array<string, mixed>
     */
    private function exercise(Exercise $exercise, Collection $last): array
    {
        return [
            'exercise_id' => $exercise->id,
            'name' => $exercise->name,
            'equipment' => $exercise->equipment?->name,
            'measure' => $exercise->measure,
            'unilateral' => $exercise->unilateral,
            'setup' => $exercise->notes,
            'tips' => $exercise->tips ?? [],
            'last' => $last->get($exercise->id),
        ];
    }

    /**
     * Dernière performance de chaque exercice : « 3×10 à 40 kg le 24/11 ».
     *
     * @param  Collection<int, Exercise>  $exercises
     * @return Collection<int, string>
     */
    private function lastPerformances(Collection $exercises): Collection
    {
        $last = collect();
        $workouts = Workout::query()->whereIn('id', WorkoutSet::query()->whereIn('exercise_id', $exercises->modelKeys())->select('workout_id'))
            ->with('sets')->latest('performed_on')->latest('id')->limit(60)->get();

        foreach ($workouts as $workout) {
            foreach ($workout->sets->groupBy('exercise_id') as $exerciseId => $sets) {
                if (! $last->has($exerciseId)) {
                    $last->put($exerciseId, WorkoutSet::describe($sets).' le '.$workout->performed_on->format('d/m'));
                }
            }
        }

        return $last;
    }

    private function account(Request $request): SyncAccount
    {
        return $request->attributes->get('syncAccount');
    }
}
