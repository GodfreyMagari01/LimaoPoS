<?php
$user = current_user();
$urls = require __DIR__ . '/../../config/global_url.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Limao POS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(app_asset('css', 'bootstrap')) ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(app_asset('css', 'icons')) ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <?php
        $homeRoute = 'auth/login';
        if ($user) {
            $homeRoute = $user['role'] === 'provider' ? 'provider/dashboard' : 'company/dashboard';
        }
        ?>
        <a class="navbar-brand" href="<?= base_url('?route=' . $homeRoute) ?>">Limao POS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if ($user): ?>
                    <li class="nav-item">
                        <span class="navbar-text text-white me-3">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['role']) ?>)
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('?route=auth/logout') ?>">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('?route=auth/login') ?>">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container-fluid py-4">
