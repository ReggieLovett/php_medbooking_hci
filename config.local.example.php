<?php
// Private settings for one computer or server.
//
// 1. Copy this file and name the copy config.local.php
// 2. Replace the values below in the copy, not here
//
// config.local.php is listed in .gitignore, so Git will not upload it.
// An environment variable with the same name is used instead, if one is set.

return [
    // Database login (these values match a default XAMPP install)
    'DB_HOST' => 'localhost',
    'DB_USER' => 'root',
    'DB_PASSWORD' => '',
    'DB_NAME' => 'appointment_booking',

    // Admin login, saved to the database when you open setup_admin.php
    'ADMIN_USERNAME' => 'change-this-username',
    'ADMIN_PASSWORD' => 'change-this-password',
    'ADMIN_FULL_NAME' => 'Administrator',
];
