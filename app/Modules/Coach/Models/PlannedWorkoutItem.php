<?php

namespace App\Modules\Coach\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Exercice d'une séance de fitness prévue : nombre de séries, répétitions (ou durée), charge de départ, repos.
 */
class PlannedWorkoutItem extends Model
{
    public $timestamps = false;

    protected $table = 'coach_planned_workout_items';

    protected $fillable = ['exercise_id', 'position', 'sets', 'reps', 'load_kg', 'duration_seconds', 'rest_seconds', 'notes'];

    protected $casts = [
        'position' => 'integer',
        'sets' => 'integer',
        'reps' => 'integer',
        'load_kg' => 'float',
        'duration_seconds' => 'integer',
        'rest_seconds' => 'integer',
    ];

    /** @return BelongsTo<PlannedWorkout, $this> */
    public function plannedWorkout(): BelongsTo
    {
        return $this->belongsTo(PlannedWorkout::class);
    }

    /** @return BelongsTo<Exercise, $this> */
    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }

    /** « 3×10 à 40 kg », « 3×45 s », « 3×12 par côté » ; exercice chargé. */
    public function target(): string
    {
        $unit = $this->duration_seconds ? $this->duration_seconds.' s' : (string) ($this->reps ?? 0);

        return $this->sets.'×'.$unit.($this->exercise?->unilateral ? ' par côté' : '').($this->load_kg ? ' à '.WorkoutSet::kg($this->load_kg) : '');
    }

    /** « 1 min 30 de repos » */
    public function restLabel(): ?string
    {
        if (! $this->rest_seconds) {
            return null;
        }
        $minutes = intdiv($this->rest_seconds, 60);
        $seconds = $this->rest_seconds % 60;

        return ($minutes ? $minutes.' min'.($seconds ? ' '.str_pad((string) $seconds, 2, '0', STR_PAD_LEFT) : '') : $seconds.' s').' de repos';
    }
}
