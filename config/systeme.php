<?php

return [
    /*
    |--------------------------------------------------------------------------
    | System-E Connection Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for connecting System-E Admin to the main System-E
    | application for data synchronization.
    |
    */

    'connection_type' => env('SYSTEME_CONNECTION_TYPE', 'database'), // 'database' or 'api'

    // Database connection (if using shared database)
    'database' => [
        'connection' => env('SYSTEME_DB_CONNECTION', 'systeme'),
        'enabled' => env('SYSTEME_DB_ENABLED', true),
    ],

    // API connection (if using API)
    'api' => [
        'base_url' => env('SYSTEME_API_URL', 'http://localhost:8001/api'),
        'token' => env('SYSTEME_API_TOKEN', ''),
        'timeout' => env('SYSTEME_API_TIMEOUT', 30),
        'enabled' => env('SYSTEME_API_ENABLED', false),
    ],

    // Sync settings
    'sync' => [
        'auto_sync' => env('SYSTEME_AUTO_SYNC', true), // Enable by default
        'sync_interval' => env('SYSTEME_SYNC_INTERVAL', 300), // seconds (5 minutes)
    ],

    // Table mappings (if using shared database)
    'tables' => [
        'predictions' => 'disaster_predictions',
        'evacuation_areas' => 'evacuation_areas',
        'facilities' => 'facilities',
        'families' => 'families',
        'evacuees' => 'evacuees',
        'updates' => 'updates',
        'emergency_alerts' => 'emergency_alerts',
    ],
];
