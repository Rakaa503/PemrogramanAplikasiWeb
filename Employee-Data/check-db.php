<?php

$db = require __DIR__ . '/config/database.php';

echo "DATABASE CONNECTED\n\n";

$tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

print_r($tables);

echo "\nUSER TABLE:\n";

$stmt = $db->query("DESCRIBE users");
print_r($stmt->fetchAll());

