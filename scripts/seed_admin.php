<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Database.php';

$hash = password_hash('admin123', PASSWORD_DEFAULT);

$db = \App\Core\Database::getInstance();

$stmt = $db->prepare("
    INSERT INTO users (full_name, email, password, role_id)
    VALUES ('Super Admin', 'admin@site.com', ?, 1)
");

$stmt->execute([$hash]);

echo "Admin created!";
