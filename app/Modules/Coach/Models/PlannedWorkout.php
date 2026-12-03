<?php

namespace App\Modules\Coach\Models;

use App\Modules\Coach\Database\Factories\PlannedWorkoutFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Séance de fitness prévue au calendrier, proposée par le coach : ses exercices avec séries, répétitions, charge et repos.
 * Faite quand une séance enregistrée (formulaire, chat ou app Dada Sync) lui est rattachée ; annulable comme une séance de course.
 */
class PlannedWorkout extends Model
{
    use BelongsToUser;

    /** @use HasFactory<PlannedWorkoutFactory> */
    use HasFactory;

    protected $table = 'coach_planned_workouts';

    protected $fillable = ['scheduled_on', 'title', 'notes', 'status', 'cancel_reason', 'workout_id'];

    protected $casts = ['scheduled_on' => 'date'];

    /** @return HasMany<PlannedWorkoutItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(PlannedWorkoutItem::class)->orderBy('position');
    }

    /** @return BelongsTo<Workout, $this> */
    public function workout(): BelongsTo
    {
        return $this->belongsTo(Workout::class);
    }

    public function isPlanned(): bool
    {
        return $this->status === 'planned';
    }

    public function isDone(): bool
    {
        return $this->status === 'done';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /** « Salle · 3 exercices » (items_count si compté, sinon exercices chargés). */
    public function itemsLabel(): string
    {
        $count = $this->items_count ?? $this->items->count();

        return 'Salle · '.$count.' exercice'.($count > 1 ? 's' : '');
    }

    /** Rattache la séance faite : la séance prévue passe à « faite ». */
    public function markDone(Workout $workout): void
    {
        $this->update(['status' => 'done', 'workout_id' => $workout->id]);
    }

    /** Résumé pour le coach : « Haut du corps : Tirage vertical 3×10 à 40 kg ; Gainage 3×45 s ». Exercices chargés. */
    public function summary(): string
    {
        return $this->title.' : '.$this->items->map(fn (PlannedWorkoutItem $item) => $item->exercise->name.' '.$item->target())->implode(' ; ');
    }

    protected static function newFactory(): PlannedWorkoutFactory
    {
        return PlannedWorkoutFactory::new();
    }
}
