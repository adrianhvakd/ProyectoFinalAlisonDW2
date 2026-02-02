<?php

return [
    'class_namespace' => 'App\\Livewire',
    'view_path' => resource_path('views/livewire'),
    'layout' => 'layouts.app',
    'lazy_placeholder' => null,
    'morphs' => [],
    'inject_assets' => true,
    'inject_html' => true,
    'legacy_mode' => false,
    'temporary_file_upload' => [
        'disk' => 'local',
        'directory' => 'livewire-tmp',
        'rules' => 'file|max:12288', // 12MB
        'middleware' => ['throttle:600,1'], // Aumentado de 60 a 600 intentos por minuto
    ],
];
