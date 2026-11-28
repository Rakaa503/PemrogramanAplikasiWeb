<?php

$db = require __DIR__ . '/config/database.php';

$stmt = $db->prepare("SELECT password FROM users WHERE username = ?");
$stmt->execute(['admin']);

$user = $stmt->fetch();

if ($user) {
    $info = password_get_info($user['password']);

    echo "PASSWORD HASH CHECK\n";
    echo "Algorithm: " . ($info['algoName'] ?? 'unknown') . "\n";

    if (($info['algoName'] ?? 'unknown') !== 'unknown') {
        echo "Status: HASH VALID\n";
    } else {
        echo "Status: BUKAN PASSWORD HASH\n";
    }
}
