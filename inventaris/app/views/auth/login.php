
<?php
$title = $title ?? 'Login';
$error = $error ?? null;
$csrfToken = $csrfToken ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> | Inventaris</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:grid;place-items:center;
            background:#f4f7fb;color:#172033;font:15px/1.6 Arial,sans-serif}
        .card{width:min(420px,calc(100% - 32px));background:white;
            padding:30px;border-radius:14px;box-shadow:0 8px 32px #17203312}
        h1{margin:0 0 6px;color:#173b72}
        .muted{color:#64748b;margin:0 0 24px}
        label{display:block;font-weight:600;margin-top:14px}
        input{width:100%;padding:12px;border:1px solid #cbd5e1;
            border-radius:8px;margin-top:6px;font:inherit}
        button{width:100%;padding:12px;margin-top:22px;border:0;
            border-radius:8px;background:#173b72;color:white;
            font:inherit;font-weight:600;cursor:pointer}
        .error{background:#fff0f0;color:#a61b1b;padding:12px;
            border-radius:8px;margin:16px 0}
        footer{text-align:center;color:#64748b;margin-top:20px;font-size:13px}
    </style>
</head>
<body>
    <main class="card">
        <h1>Inventaris</h1>
        <p class="muted">Masuk ke akun untuk melanjutkan.</p>

        <?php if (is_string($error) && $error !== ''): ?>
            <div class="error" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= htmlspecialchars(
            url('auth/login'),
            ENT_QUOTES,
            'UTF-8'
        ) ?>">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="username">Username</label>
            <input
                id="username"
                name="username"
                type="text"
                maxlength="50"
                autocomplete="username"
                required
                autofocus
            >

            <label for="password">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
            >

            <button type="submit">Login</button>
        </form>

        <footer>Inventaris &middot; PHP MVC &middot; MySQL</footer>
    </main>
</body>
</html>
