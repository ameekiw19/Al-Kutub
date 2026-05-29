<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mobile + Firebase integration
    |--------------------------------------------------------------------------
    |
    | project_id harus sama dengan:
    | - storage/app/firebase-auth.json (service account)
    | - AlKutub/app/google-services.json
    | - alkutub.firebase.project.id di AlKutub/gradle.properties
    |
    */

    'firebase_project_id' => env('FIREBASE_PROJECT_ID', 'al-kutub-650c7'),

    'firebase_auth_file' => env('FCM_AUTH_FILE', storage_path('app/firebase-auth.json')),

];
