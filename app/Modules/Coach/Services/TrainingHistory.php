<?php

namespace App\Modules\Coach\Services;

use App\Models\User;
use App\Modules\Coach\Models\RunningActivity;
use App\Modules\Coach\Models\Workout;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

/**
 * Historique des séances faites, courses et séances de salle mêlées, de la plus récente à la plus ancienne,
 * selon les sous-modules ouverts. Une séance de salle n'ayant qu'une date, elle passe après les courses du même jour.
 */
class TrainingHistory
{
    /**
     * Les dernières séances, pour l'accueil : courses en résumé (sans tracé), séances de salle avec leur nombre de séries (sets_count).
     *
     * @return Collection<int, RunningActivity|Workout>
     */
    public function recent(User $user, int $limit): Collection
    {
        return $this->latest($user, $limit, summary: true)->take($limit)->values();
    }

    /** Une page de l'historique : courses complètes (pour leur carte), séances de salle avec séries et exercices. */
    public function paginate(User $user, int $perPage): LengthAwarePaginator
    {
        $page = Paginator::resolveCurrentPage();
        $entries = $this->latest($user, $page * $perPage, summary: false)->slice(($page - 1) * $perPage, $perPage)->values();
        $total = ($this->runs($user)?->count() ?? 0) + ($this->workouts($user)?->count() ?? 0);

        return new LengthAwarePaginator($entries, $total, $perPage, $page, ['path' => Paginator::resolveCurrentPath()]);
    }

    /**
     * Les $take dernières séances de chaque sorte (lues sur leur index), mêlées et triées.
     *
     * @return Collection<int, RunningActivity|Workout>
     */
    private function latest(User $user, int $take, bool $summary): Collection
    {
        $runs = $this->runs($user)?->when($summary, fn ($query) => $query->summary())->with('session')->latest('started_at')->limit($take)->get() ?? collect();
        $workouts = $this->workouts($user)
            ?->when($summary, fn ($query) => $query->withCount('sets'), fn ($query) => $query->with('sets.exercise'))
            ->with('plannedWorkout')->latest('performed_on')->latest('id')->limit($take)->get() ?? collect();

        return $runs->toBase()->concat($workouts)
            ->sortByDesc(fn (RunningActivity|Workout $entry) => $entry instanceof Workout ? $entry->performed_on->toDateString() : $entry->started_at->toDateTimeString())
            ->values();
    }

    /** @return Builder<RunningActivity>|null null si Running n'est pas ouvert */
    private function runs(User $user): ?Builder
    {
        return $user->hasModuleFeature('coach', 'running') ? RunningActivity::ownedBy($user) : null;
    }

    /** @return Builder<Workout>|null null si Fitness n'est pas ouvert */
    private function workouts(User $user): ?Builder
    {
        return $user->hasModuleFeature('coach', 'fitness') ? Workout::ownedBy($user) : null;
    }
}
