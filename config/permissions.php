<?php

return [
    'admin' => [
        'dashboard' => false,
        'add_data' => true,
        'view_all_data' => true,
        'edit_data' => true,
        'delete_data' => true,
        'export_excel' => true,
        'manage_users' => true,
        'manage_settings' => true,
        'view_profile' => false,
    ],

    'manager' => [
        'dashboard' => true,
        'add_data' => true,
        'view_all_data' => true,
        'edit_data' => true,
        'delete_data' => false,
        'export_excel' => false,
        'manage_users' => false,
        'manage_settings' => false,
        'view_profile' => true,
    ],

    'support' => [
        'dashboard' => true,
        'add_data' => true,
        'view_all_data' => false,
        'edit_data' => false,
        'delete_data' => false,
        'export_excel' => false,
        'manage_users' => false,
        'manage_settings' => false,
        'view_profile' => true,
    ],

];
