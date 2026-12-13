<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-5.5'), // recherche web libre
        'extract_model' => env('OPENAI_EXTRACT_MODEL', 'gpt-6-luna'), // extraction depuis les pages des sources
        // Effort de raisonnement des modèles qui raisonnent (gpt-6-luna : none, low, medium…). Vide pour un modèle qui ne raisonne pas.
        'extract_reasoning' => env('OPENAI_EXTRACT_REASONING', 'none'),
    ],

    'anthropic' => [
        'key' => env('ANTHROPIC_API_KEY'),
        'model' => env('ANTHROPIC_MODEL', 'claude-sonnet-5-5'),
        'extract_model' => env('ANTHROPIC_EXTRACT_MODEL', 'claude-haiku-5-5'),
    ],

    // Application Strava du coach (strava.com/settings/api) : connexion des comptes et webhook des nouvelles activités.
    'strava' => [
        'client_id' => env('STRAVA_CLIENT_ID'),
        'client_secret' => env('STRAVA_CLIENT_SECRET'),
        'webhook_verify_token' => env('STRAVA_WEBHOOK_VERIFY_TOKEN'), // chaîne au choix, renvoyée par Strava à l'abonnement
        'subscription_id' => env('STRAVA_SUBSCRIPTION_ID'), // donné par « php artisan coach:strava-webhook --create »
    ],

    // Client OAuth Google du coach (Google Cloud → Google Auth Platform → Clients) : lecture des courses via la Google Health API.
    'google_health' => [
        'client_id' => env('GOOGLE_HEALTH_CLIENT_ID'),
        'client_secret' => env('GOOGLE_HEALTH_CLIENT_SECRET'),
    ],

    'firecrawl' => [
        'key' => env('FIRECRAWL_API_KEY'),
        'max_age' => (int) env('FIRECRAWL_MAX_AGE', 3600000), // ms : copie en cache Firecrawl acceptée (1 h)
        'max_chars' => (int) env('FIRECRAWL_MAX_CHARS', 40000), // taille max d'une page envoyée à l'IA
    ],

];
