<?php

return [
    'max_payload_kb' => (int) env('COA_MAX_PAYLOAD_KB', 256),
    'max_turn_jump' => (int) env('COA_MAX_TURN_JUMP', 5),
    'tolerance' => (float) env('COA_TOLERANCE', 1.5),
    'timestamp_window_seconds' => (int) env('COA_TIMESTAMP_WINDOW', 60),
    'save_disk' => env('SAVE_DISK', 'local'),

    'allowed_slots' => ['auto_save', 'slot_1', 'slot_2'],
    'allowed_phases' => ['DAY_KINGDOM', 'NIGHT_FEAST', 'AUTOBATTLE'],
    'allowed_milestones' => ['before_boss', 'before_shadow_feast'],

    'base_income' => [
        'wood' => 5,
        'stone' => 3,
        'food' => 8,
        'silver_sigil' => 0,
    ],

    'production' => [
        'Farm' => ['food' => 10],
        'Lumberyard' => ['wood' => 8],
        'Quarry' => ['stone' => 6],
        'Forge' => ['stone' => 4],
    ],

    'event_allowance' => [
        'wood' => 50,
        'stone' => 30,
        'food' => 50,
        'silver_sigil' => 0,
    ],

    'initial_cap' => [
        'wood' => 200,
        'stone' => 150,
        'food' => 250,
        'silver_sigil' => 5,
    ],

    'initial_max_building_levels' => 6,
    'max_silver_sigil_gain_per_save' => 2,
    'max_building_level' => 3,
    'max_build_per_turn' => 2,
    'building_whitelist' => ['Farm', 'Lumberyard', 'Quarry', 'Forge', 'RuneTower', 'Barracks'],
    'sigil_whitelist' => ['sigil_ember', 'sigil_blood_pact', 'sigil_ash_crown', 'sigil_void_ward'],
    'max_sigil_unlock_per_save' => 2,

    'max_auto_snapshots' => 10,
    'max_milestone_snapshots' => 20,

    'cooldown_enabled' => (bool) env('COA_COOLDOWN_ENABLED', true),
    'cooldown_threshold' => (int) env('COA_COOLDOWN_THRESHOLD', 5),
    'cooldown_window_minutes' => (int) env('COA_COOLDOWN_WINDOW_MINUTES', 10),
    'cooldown_duration_minutes' => (int) env('COA_COOLDOWN_DURATION_MINUTES', 15),

    'admin_user' => env('COA_ADMIN_USER', 'admin'),
    'admin_password' => env('COA_ADMIN_PASSWORD', 'crownofash'),
    'admin_auth_enabled' => (bool) env('COA_ADMIN_AUTH_ENABLED', false),
];
