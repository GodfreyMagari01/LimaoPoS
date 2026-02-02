<?php
$config = require __DIR__ . '/app.php';
$baseUrl = rtrim($config['base_url'], '/');

return [
    'base_url' => $baseUrl,
    'assets' => [
        'css' => [
            'bootstrap' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
            'icons' => 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css',
        ],
        'js' => [
            'bootstrap' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        ],
    ],
];
