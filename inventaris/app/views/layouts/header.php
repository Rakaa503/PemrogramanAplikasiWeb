```php
<?php
$pageTitle = $pageTitle ?? 'Inventaris';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$currentUrl = trim(
    (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'),
    '/'
);

$currentPage = strtolower(explode('/', $currentUrl)[0] ?? '');

$user = $_SESSION['user'] ?? [];
$userName = (string) ($user['name'] ?? $user['username'] ?? 'User');
$userRole = (string) ($user['role'] ?? 'user');

$navigation = [
    ['label' => 'Dashboard', 'path' => 'dashboard', 'icon' => '▦'],
    ['label' => 'Kategori', 'path' => 'categories', 'icon' => '▤'],
    ['label' => 'Barang', 'path' => 'items', 'icon' => '▣'],
    ['label' => 'Transaksi', 'path' => 'transactions', 'icon' => '⇄'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Inventaris</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7fb;
            color: #172033;
            font: 15px/1.6 Arial, sans-serif;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #fff;
            border-bottom: 1px solid #e5eaf2;
            box-shadow: 0 3px 12px rgba(23, 32, 51, .04);
        }

        .navbar-inner {
            max-width: 1200px;
            min-height: 76px;
            margin: auto;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #173b72;
            text-decoration: none;
            font-size: 20px;
            font-weight: 800;
            white-space: nowrap;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #173b72;
            color: white;
            font-size: 22px;
        }

        .brand small {
            display: block;
            color: #7b879b;
            font-size: 11px;
            font-weight: 500;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .navbar-menu a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 13px;
            border-radius: 9px;
            color: #596579;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .2s ease;
        }

        .navbar-menu a:hover {
            background: #f0f5fc;
            color: #173b72;
        }

        .navbar-menu a.active {
            background: #eaf1fc;
            color: #173b72;
        }

        .navbar-account {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .account-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .account-avatar {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e5edfa;
            color: #173b72;
            font-weight: 800;
        }

        .account-name {
            color: #172033;
            font-size: 13px;
            font-weight: 700;
        }

        .account-role {
            color: #7b879b;
            font-size: 11px;
            text-transform: capitalize;
        }

        .logout-button {
            padding: 9px 12px;
            border: 1px solid #f0c7c7;
            border-radius: 8px;
            background: #fff;
            color: #b42318;
            text-decoration: none;
            font: inherit;
            font-size: 13px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #fff1f1;
        }

        .navbar-toggle {
            display: none;
            padding: 8px 12px;
            border: 1px solid #dbe2ec;
            border-radius: 8px;
            background: white;
            color: #173b72;
            font-size: 20px;
            cursor: pointer;
        }

        main {
            max-width: 1100px;
            margin: 28px auto;
            padding: 0 20px;
        }

        .panel {
            margin-bottom: 20px;
            padding: 22px;
            border-radius: 12px;
            background: white;
            box-shadow: 0 3px 14px #1720330d;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        input, textarea {
            width: 100%;
            margin: 5px 0 14px;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font: inherit;
        }

        button, .button {
            display: inline-block;
            padding: 10px 15px;
            border: 0;
            border-radius: 7px;
            background: #173b72;
            color: white;
            text-decoration: none;
            font: inherit;
            cursor: pointer;
        }

        .danger {
            background: #b42318;
        }

        .muted {
            color: #64748b;
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px 16px;
            border-radius: 8px;
            background: #e8f7ed;
            color: #17663a;
        }

        .alert.error {
            background: #fff0f0;
            color: #a61b1b;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 550px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e8edf4;
            text-align: left;
        }

        th {
            background: #edf3fb;
        }

        footer {
            padding: 24px;
            color: #64748b;
            text-align: center;
        }

        @media (max-width: 900px) {
            .navbar-inner {
                flex-wrap: wrap;
                gap: 12px;
            }

            .navbar-toggle {
                display: block;
                margin-left: auto;
            }

            .navbar-menu {
                display: none;
                width: 100%;
                align-items: stretch;
                flex-direction: column;
                order: 3;
            }

            .navbar-menu.open {
                display: flex;
            }

            .navbar-menu a {
                padding: 12px;
            }

            .navbar-account {
                margin-left: auto;
            }

            .account-details {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .navbar-inner {
                padding: 12px;
                gap: 10px;
            }

            .brand {
                font-size: 17px;
            }

            .brand-icon {
                width: 36px;
                height: 36px;
            }

            .brand small {
                display: none;
            }

            .logout-button {
                padding: 8px;
                font-size: 12px;
            }

            main {
                margin-top: 20px;
                padding: 0 12px;
            }
        }
    </style>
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
            type="button"
            aria-label="Buka navigasi"
            aria-expanded="false"
            onclick="toggleNavbar(this)"
        >☰</button>

        <nav class="navbar-menu" id="navbarMenu">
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
                    <span><?= $item['icon'] ?></span>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="navbar-account">
            <div class="account-info">
                <div class="account-avatar">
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
                    Logout ↗
                </button>
            </form>
        </div>
    </div>
</header>

<main>
<?php if (is_array($flash)): ?>
    <div class="alert <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>">
        <?= e($flash['message'] ?? '') ?>
    </div>
<?php endif; ?>

<script>
function toggleNavbar(button) {
    const menu = document.getElementById('navbarMenu');
    const isOpen = menu.classList.toggle('open');

    button.setAttribute('aria-expanded', String(isOpen));
}
</script>
```