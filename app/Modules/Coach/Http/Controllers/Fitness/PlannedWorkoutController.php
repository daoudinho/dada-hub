<?php

namespace App\Modules\Coach\Http\Controllers\Fitness;

use App\Http\Controllers\Controller;
use App\Modules\Coach\Models\PlannedWorkout;
use App\Modules\Coach\Services\CoachConversation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Annulation d'une séance de fitness prévue : comme pour la course, le coach demandera pourquoi pour adapter la suite.
 */
class PlannedWorkoutController extends Controller
{
    public function cancel(Request $request, PlannedWorkout $plannedWorkout, CoachConversation $coach): RedirectResponse
    {
        Gate::authorize('update', $plannedWorkout);
        abort_unless($plannedWorkout->isPlanned(), 422, 'Cette séance n\'est plus prévue.');

        $data = $request->validate(['reason' => ['nullable', 'string', 'max:500']]);

        $coach->cancel($request->user(), $plannedWorkout, $data['reason'] ?? null);

        return back()->with('status', 'Séance annulée. Ton coach voudra en parler pour adapter la suite.');
    }
}
