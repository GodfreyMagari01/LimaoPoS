<?php
function config(string $key, $default = null)
{
    static $config;
    if ($config === null) {
        $config = require __DIR__ . '/../config/app.php';
    }

    $segments = explode('.', $key);
    $value = $config;
    foreach ($segments as $segment) {
        if (is_array($value) && array_key_exists($segment, $value)) {
            $value = $value[$segment];
        } else {
            return $default;
        }
    }

    return $value;
}

function app_asset(string $type, string $name): string
{
    static $urls;
    if ($urls === null) {
        $urls = require __DIR__ . '/../config/global_url.php';
    }

    return $urls['assets'][$type][$name] ?? '';
}

function base_url(string $path = ''): string
{
    static $urls;
    if ($urls === null) {
        $urls = require __DIR__ . '/../config/global_url.php';
    }

    return rtrim($urls['base_url'], '/') . '/' . ltrim($path, '/');
}

function redirect(string $route): void
{
    header('Location: ' . base_url('?route=' . $route));
    exit;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_role(array $roles): void
{
    $user = current_user();
    if (!$user || !in_array($user['role'], $roles, true)) {
        redirect('auth/login');
    }
}
