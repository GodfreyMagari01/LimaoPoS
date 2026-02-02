<?php
session_start();

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/global_url.php';
require_once __DIR__ . '/helpers/functions.php';

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/core/' . $class . '.php',
        __DIR__ . '/controllers/' . $class . '.php',
        __DIR__ . '/models/' . $class . '.php',
        __DIR__ . '/services/' . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

$routes = require __DIR__ . '/routes.php';
