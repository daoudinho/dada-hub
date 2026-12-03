<?php

namespace App\Modules\Coach\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Coach\Models\Conversation;
use App\Modules\Coach\Models\DailyWellness;
use App\Modules\Coach\Models\Goal;
use App\Modules\Coach\Models\PlannedWorkout;
use App\Modules\Coach\Models\Profile;
use App\Modules\Coach\Models\RunningActivity;
use App\Modules\Coach\Models\RunningSession;
use App\Modules\Coach\Models\WeightEntry;
use App\Modules\Coach\Models\Workout;
use App\Modules\Coach\Services\Charts;
use App\Modules\Coach\Services\CycleTracker;
use App\Modules\Coach\Services\GettingStarted;
use App\Modules\Coach\Services\RunningRecords;
use App\Modules\Coach\Services\TrainingHistory;
use App\Modules\Coach\Services\TrainingLoad;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Accueil : objectif, actions en attente, prochaines séances et historique (course et salle), puis selon les sous-modules
 * ouverts (Running : exploits, kilomètres ; Fitness : raccourci en tête et poids), récupération et cycle.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request, Charts $charts, TrainingLoad $trainingLoad, CycleTracker $cycleTracker, RunningRecords $records, GettingStarted $gettingStarted, TrainingHistory $history): View
    {
        $user = $request->user();
        $running = $user->hasModuleFeature('coach', 'running');
        $fitness = $user->hasModuleFeature('coach', 'fitness');

        $weights = WeightEntry::ownedBy($user)
            ->where('measured_on', '>=', today()->subDays((int) config('coach.weight_chart_days')))
            ->orderBy('measured_on')
            ->get();
        $goals = Goal::ownedBy($user)->where('status', 'active')->orderBy('event_date')->get();
        $hasOnboarding = Conversation::ownedBy($user)->where('kind', 'onboarding')->exists();
        // Dernière course de la semaine, tant que son parcours (ressenti → débrief → bilan) n'est pas fini, ou 2 jours après.
        $lastRun = $running ? RunningActivity::ownedBy($user)->summary()->with(['session', 'suggestedSession', 'debrief'])->where('started_at', '>=', today()->subDays(7))->latest('started_at')->first() : null;
        if ($lastRun?->review && $lastRun->started_at->lt(today()->subDays(2))) {
            $lastRun = null;
        }

        return view('coach::dashboard', [
            'running' => $running,
            'fitness' => $fitness,
            'lastWorkout' => $fitness ? Workout::ownedBy($user)->latest('performed_on')->latest('id')->first() : null,
            'exploits' => $running ? $records->exploits($user) : [],
            'profile' => Profile::ownedBy($user)->first(),
            'goal' => $goals->firstWhere('priority', 'main'),
            'intermediateGoals' => $goals->where('priority', 'intermediate')->values(),
            'lastRun' => $lastRun,
            'lastRunHasFeedback' => $lastRun?->feedbacks()->exists() ?? false,
            // Nuit mesurée par la montre : la question du sommeil disparaît du ressenti.
            'lastRunNight' => $lastRun ? DailyWellness::measuredNights($user, [$lastRun->started_at])->first() : null,
            // Le débrief de la dernière course est proposé dans sa carte.
            'awaiting' => Conversation::ownedBy($user)->whereIn('kind', ['debrief', 'cancellation'])->where('status', '!=', 'closed')
                ->when($lastRun, fn ($query) => $query->where(fn ($query) => $query->whereNull('activity_id')->orWhere('activity_id', '!=', $lastRun->id)))
                ->latest()->get(),
            'recent' => $history->recent($user, 5),
            'hasOnboarding' => $hasOnboarding,
            // Tant que l'athlète n'a pas fait connaissance avec son coach : parcours de démarrage.
            'start' => $hasOnboarding || $goals->isNotEmpty() ? null : $gettingStarted->status($user),
            'upcoming' => $this->upcomingSessions($user, $running, $fitness),
            'cycle' => $cycleTracker->status($user),
            'wellness' => DailyWellness::ownedBy($user)->where('day', '>=', today()->subDays(2))->orderByDesc('day')->first(),
            'recoverySignals' => $trainingLoad->recoverySignals($user),
            'autoSync' => RunningActivity::syncedFor($user),
            'weights' => $weights,
            'latestWeight' => WeightEntry::ownedBy($user)->orderByDesc('measured_on')->first(),
            'weightChart' => $charts->weight($weights),
            'distanceChart' => $charts->distance($trainingLoad->weeklyDistance($user, (int) config('coach.distance_chart_weeks'))),
        ]);
    }

    /**
     * Séances prévues sur 7 jours, course et salle mêlées par date (la course d'abord le même jour).
     *
     * @return Collection<int, RunningSession|PlannedWorkout>
     */
    private function upcomingSessions(User $user, bool $running, bool $fitness): Collection
    {
        $period = [today(), today()->addDays(7)];
        $sessions = $running
            ? RunningSession::ownedBy($user)->where('status', 'planned')->whereBetween('scheduled_on', $period)->get()
            : collect();
        $workouts = $fitness
            ? PlannedWorkout::ownedBy($user)->withCount('items')->where('status', 'planned')->whereBetween('scheduled_on', $period)->get()
            : collect();

        return $sessions->toBase()->concat($workouts)->sortBy(fn (RunningSession|PlannedWorkout $session) => $session->scheduled_on->toDateString())->values();
    }
}
