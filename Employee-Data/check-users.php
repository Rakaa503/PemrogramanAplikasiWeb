<?php

$db = require __DIR__ . '/config/database.php';

$stmt = $db->query("SELECT id, username FROM users");

print_r($stmt->fetchAll());

