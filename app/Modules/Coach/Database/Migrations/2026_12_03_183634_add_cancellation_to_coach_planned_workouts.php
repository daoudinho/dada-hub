<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Séance de fitness prévue annulable comme une séance de course : raison facultative, et retour avec le coach
 * dans une conversation rattachée à la séance.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coach_planned_workouts', function (Blueprint $t) {
            $t->string('cancel_reason', 500)->nullable()->after('status'); // status : planned, done, cancelled
        });

        Schema::table('coach_conversations', function (Blueprint $t) {
            $t->foreignId('planned_workout_id')->nullable()->after('session_id')->constrained('coach_planned_workouts')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('coach_conversations', function (Blueprint $t) {
            $t->dropConstrainedForeignId('planned_workout_id');
        });

        Schema::table('coach_planned_workouts', function (Blueprint $t) {
            $t->dropColumn('cancel_reason');
        });
    }
};
