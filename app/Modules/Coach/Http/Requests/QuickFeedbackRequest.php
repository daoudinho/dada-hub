<?php

namespace App\Modules\Coach\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Ressenti rapide : effort, forme avant la séance (5 = pleine forme), sommeil, et les douleurs éventuelles décrites librement.
 */
class QuickFeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles partagées avec la saisie d'une course (ActivityRequest).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public static function feedbackRules(bool $required = true): array
    {
        return [
            'rpe' => [$required ? 'required' : 'nullable', 'integer', 'between:1,10'],
            'freshness' => [$required ? 'required' : 'nullable', 'integer', 'between:1,5'],
            'sleep' => ['nullable', 'integer', 'between:1,5'],
            'pain_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return self::feedbackRules();
    }
}
