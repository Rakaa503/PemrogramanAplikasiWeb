<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Inventaris';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$currentUrl = trim(
    (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'),
    '/'
);

$urlSegments = explode('/', $currentUrl);
$currentPage = strtolower($urlSegments[0] ?? '');

$user = $_SESSION['user'] ?? [];
$userName = (string) ($user['name'] ?? $user['username'] ?? 'User');
$userRole = (string) ($user['role'] ?? 'user');

$navigation = [
    ['label' => 'Dashboard', 'path' => 'dashboard', 'icon' => '▦'],
    ['label' => 'Barang', 'path' => 'items', 'icon' => '▣'],
    ['label' => 'Kategori', 'path' => 'categories', 'icon' => '▤'],
    ['label' => 'Transaksi', 'path' => 'transactions', 'icon' => '⇄'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?> | Inventaris</title>

    <link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
</head>
<body>

<header class="navbar">
    <div class="navbar-inner">

        <a class="brand" href="<?= e(url('dashboard')) ?>">
            <span class="brand-icon">▦</span>

            <span>
                Inventaris
                <small>Inventory Management System</small>
            </span>
        </a>

        <button
            class="navbar-toggle"
            id="navbarToggle"
            type="button"
            aria-label="Buka navigasi"
            aria-controls="navbarMenu"
            aria-expanded="false"
        >☰</button>

        <nav class="navbar-menu" id="navbarMenu" aria-label="Navigasi utama">
            <?php foreach ($navigation as $item): ?>
                <?php
                $active = $currentPage === $item['path']
                    || ($currentPage === '' && $item['path'] === 'dashboard');
                ?>

                <a
                    href="<?= e(url($item['path'])) ?>"
                    class="<?= $active ? 'active' : '' ?>"
                    <?= $active ? 'aria-current="page"' : '' ?>
                >
                    <span aria-hidden="true"><?= $item['icon'] ?></span>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="navbar-account">
            <div class="account-info">
                <div class="account-avatar" aria-hidden="true">
                    <?= e(strtoupper(substr($userName, 0, 1))) ?>
                </div>

                <div class="account-details">
                    <div class="account-name"><?= e($userName) ?></div>
                    <div class="account-role"><?= e($userRole) ?></div>
                </div>
            </div>

            <form action="<?= e(url('auth/logout')) ?>" method="POST">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e((string) ($_SESSION['csrf_token'] ?? '')) ?>"
                >

                <button class="logout-button" type="submit">
                    Logout
                </button>
            </form>
        </div>

    </div>
</header>

<main>
    <?php if (is_array($flash)): ?>
        <div
            class="alert <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>"
            role="status"
        >
            <?= e($flash['message'] ?? '') ?>
        </div>
    <?php endif; ?>
