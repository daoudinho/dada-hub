<?php

namespace App\Modules\Coach\Database\Factories;

use App\Models\User;
use App\Modules\Coach\Models\Exercise;
use App\Modules\Coach\Models\PlannedWorkout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlannedWorkout>
 */
class PlannedWorkoutFactory extends Factory
{
    protected $model = PlannedWorkout::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'scheduled_on' => today(),
            'title' => 'Renfo jambes',
            'status' => 'planned',
        ];
    }

    /**
     * Avec un exercice : 3 séries de 10 à 40 kg, 90 s de repos.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function withItem(Exercise $exercise, array $attributes = []): static
    {
        return $this->afterCreating(fn (PlannedWorkout $planned) => $planned->items()->create($attributes + [
            'exercise_id' => $exercise->id,
            'position' => $planned->items()->count() + 1,
            'sets' => 3,
            'reps' => 10,
            'load_kg' => 40,
            'rest_seconds' => 90,
        ]));
    }
}
