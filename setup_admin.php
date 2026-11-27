<?php
// Run once after importing SQL. Delete this file after setup.
require_once __DIR__.'/includes/functions.php';

$username = 'riddhi';
$email = 'riddhi@example.com';
$password = 'riddhi one two three';

// Support an existing database created before the username column was added.
$check = db()->query("SHOW COLUMNS FROM admins LIKE 'username'");
if (!$check->fetch()) {
    db()->exec("ALTER TABLE admins ADD username VARCHAR(80) NULL UNIQUE AFTER name");
}

$q = db()->prepare("SELECT id FROM admins WHERE username=? OR email=? LIMIT 1");
$q->execute([$username, $email]);
$existing = $q->fetch();
$hash = password_hash($password, PASSWORD_DEFAULT);
if ($existing) {
    $update = db()->prepare("UPDATE admins SET name=?, username=?, email=?, password_hash=?, status='active' WHERE id=?");
    $update->execute(['Riddhi', $username, $email, $hash, $existing['id']]);
} else {
    $insert = db()->prepare("INSERT INTO admins(name,username,email,password_hash) VALUES(?,?,?,?)");
    $insert->execute(['Riddhi', $username, $email, $hash]);
}

echo 'Admin account is ready. Username: riddhi | Password: riddhi one two three. Delete setup_admin.php now.';
