<?php
// Admin Account Setup
// Saves the admin login from config.local.php (or environment variables) to the database.
// Open it once after setup_db.php, or again to change the password. Then delete it from the server.

mysqli_report(MYSQLI_REPORT_OFF); // show the short messages below instead of a raw PHP error
require_once __DIR__ . '/config.php';

$adminUsername = trim(app_setting('ADMIN_USERNAME'));
$adminPassword = app_setting('ADMIN_PASSWORD');
$adminFullName = trim(app_setting('ADMIN_FULL_NAME', 'Administrator'));

if ($adminUsername === '' || $adminPassword === '') {
    die('No admin account was saved. Set ADMIN_USERNAME and ADMIN_PASSWORD in config.local.php first.');
}
if ($adminUsername === 'change-this-username' || $adminPassword === 'change-this-password') {
    die('No admin account was saved. Replace the example username and password in config.local.php first.');
}
if (strlen($adminPassword) < 12) {
    die('No admin account was saved. Use an admin password with at least 12 characters.');
}

$passwordHash = password_hash($adminPassword, PASSWORD_DEFAULT);

// username is UNIQUE, so this adds the admin or updates the existing one
$stmt = $conn->prepare(
    'INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), full_name = VALUES(full_name)'
);
if (!$stmt) {
    die('No admin account was saved. Run setup_db.php first so the admins table exists.');
}
$stmt->bind_param('sss', $adminUsername, $passwordHash, $adminFullName);
if (!$stmt->execute()) {
    die('No admin account was saved because of a database error.');
}
$stmt->close();

echo 'Admin account saved.<br>';

// An older admin account keeps its old password, so point it out
$stmt = $conn->prepare('SELECT COUNT(*) FROM admins WHERE username <> ?');
$stmt->bind_param('s', $adminUsername);
$stmt->execute();
$stmt->bind_result($otherAdmins);
$stmt->fetch();
$stmt->close();

if ($otherAdmins > 0) {
    echo "Warning: $otherAdmins other admin account(s) can still log in with their own passwords. Delete any you do not use from the admins table.<br>";
}

$conn->close();
echo '<br>Now delete setup_db.php and setup_admin.php from the server, then log in at admin_login.php.<br>';
?>
