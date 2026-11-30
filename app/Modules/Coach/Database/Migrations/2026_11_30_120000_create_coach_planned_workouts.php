<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fitness au calendrier : séances prévues par le coach (exercices, séries × répétitions × charge, repos),
 * consignes de placement par exercice, et séances reçues de l'app Dada Sync (identifiant de l'app, contre les doublons).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coach_exercises', function (Blueprint $t) {
            $t->json('tips')->nullable(); // consignes de placement courtes : « coudes serrés », « dos collé au dossier »
        });

        Schema::create('coach_planned_workouts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('scheduled_on');
            $t->string('title', 150); // « Haut du corps », « Renfo jambes »
            $t->text('notes')->nullable(); // échauffement, retour au calme, consignes générales
            $t->string('status', 10)->default('planned'); // planned, done
            $t->foreignId('workout_id')->nullable()->constrained('coach_workouts')->nullOnDelete(); // séance faite
            $t->timestamps();
            $t->index(['user_id', 'scheduled_on']);
        });

        Schema::create('coach_planned_workout_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('planned_workout_id')->constrained('coach_planned_workouts')->cascadeOnDelete();
            $t->foreignId('exercise_id')->constrained('coach_exercises')->cascadeOnDelete();
            $t->unsignedSmallInteger('position');
            $t->unsignedTinyInteger('sets')->default(1);
            $t->unsignedSmallInteger('reps')->nullable();
            $t->decimal('load_kg', 6, 2)->nullable();
            $t->unsignedSmallInteger('duration_seconds')->nullable();
            $t->unsignedSmallInteger('rest_seconds')->nullable();
            $t->string('notes', 500)->nullable(); // consigne propre à cette séance : « tempo lent à la descente »
        });

        Schema::table('coach_workouts', function (Blueprint $t) {
            $t->string('client_uuid', 36)->nullable(); // séance saisie dans l'app : un renvoi n'en crée pas une deuxième
            $t->unique(['user_id', 'client_uuid']);
        });
    }

    public function down(): void
    {
        Schema::table('coach_workouts', function (Blueprint $t) {
            $t->dropUnique(['user_id', 'client_uuid']);
            $t->dropColumn('client_uuid');
        });
        Schema::dropIfExists('coach_planned_workout_items');
        Schema::dropIfExists('coach_planned_workouts');
        Schema::table('coach_exercises', function (Blueprint $t) {
            $t->dropColumn('tips');
        });
    }
};
