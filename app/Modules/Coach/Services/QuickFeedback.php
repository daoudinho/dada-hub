<?php

namespace App\Modules\Coach\Services;

use App\Modules\Coach\Models\Feedback;
use App\Modules\Coach\Models\RunningActivity;

/**
 * Enregistre un ressenti rapide (formulaire) pour une course. La forme saisie (5 = pleine forme) est gardée en fatigue
 * (5 = épuisé), l'échelle commune avec le coach ; les douleurs, décrites librement, sont gardées en note.
 */
class QuickFeedback
{
    /**
     * @param  array{rpe?: ?int, freshness?: ?int, sleep?: ?int, pain_notes?: ?string}  $data
     */
    public function record(RunningActivity $activity, array $data): ?Feedback
    {
        $fatigue = isset($data['freshness']) ? 6 - (int) $data['freshness'] : null;
        $pains = filled($data['pain_notes'] ?? null) ? [['note' => trim($data['pain_notes'])]] : null;
        if (! isset($data['rpe']) && ! $fatigue && ! isset($data['sleep']) && ! $pains) {
            return null;
        }

        $feedback = new Feedback([
            'source' => 'form',
            'activity_id' => $activity->id,
            'session_id' => $activity->session_id,
            'rpe' => $data['rpe'] ?? null,
            'fatigue' => $fatigue,
            'sleep' => $data['sleep'] ?? null,
            'pains' => $pains,
        ]);
        $feedback->user()->associate($activity->user_id)->save();

        if (isset($data['rpe'])) {
            $activity->update(['rpe' => $data['rpe']]);
        }

        return $feedback;
    }
}
