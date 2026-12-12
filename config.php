<?php
// Database Configuration
// Do not write passwords here. Put them in config.local.php (see config.local.example.php).
require_once __DIR__ . '/settings.php';

$servername = app_setting('DB_HOST', 'localhost');
$username = app_setting('DB_USER', 'root');
$password = app_setting('DB_PASSWORD');
$dbname = app_setting('DB_NAME', 'appointment_booking');

// Create connection using MySQLi
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");

/**
 * Ensure baseline doctors exist so booking/admin pages always have options.
 * Existing doctor rows are preserved; only missing defaults are inserted.
 * If no doctors are active, default doctors are re-activated.
 */
function ensure_default_doctors(mysqli $conn): void {
    $defaults = [
        ['Rhys Suyu', 'Neurologist', '10:00:00', '16:00:00', 'Mon,Tue,Thu,Fri'],
        ['Reggie Lovett', 'Cardiologist', '09:00:00', '13:00:00', 'Mon,Wed,Fri'],
        ['Vince Avena', 'Pediatrician', '09:00:00', '17:00:00', 'Mon,Tue,Wed,Thu,Fri'],
        ['Yohann Tomas', 'Dermatologist', '11:00:00', '17:00:00', 'Tue,Wed,Thu,Sat'],
        ['Xerg Magpantay', 'Gastroenterologist', '08:30:00', '14:30:00', 'Mon,Tue,Thu,Fri']
    ];

    foreach ($defaults as $doctor) {
        [$name, $specialty, $from, $to, $days] = $doctor;
        $nameEsc = $conn->real_escape_string($name);
        $specialtyEsc = $conn->real_escape_string($specialty);
        $fromEsc = $conn->real_escape_string($from);
        $toEsc = $conn->real_escape_string($to);
        $daysEsc = $conn->real_escape_string($days);

        $exists = $conn->query("SELECT id FROM doctors WHERE name = '$nameEsc' LIMIT 1");
        if ($exists && $exists->num_rows === 0) {
            $conn->query("INSERT INTO doctors (name, specialty, available_from, available_to, work_days, is_active) VALUES ('$nameEsc', '$specialtyEsc', '$fromEsc', '$toEsc', '$daysEsc', 1)");
        }
    }

    $activeCountResult = $conn->query("SELECT COUNT(*) AS count FROM doctors WHERE is_active = 1");
    $activeCountRow = $activeCountResult ? $activeCountResult->fetch_assoc() : ['count' => 0];
    $activeCount = intval($activeCountRow['count'] ?? 0);

    if ($activeCount === 0) {
        foreach ($defaults as $doctor) {
            $nameEsc = $conn->real_escape_string($doctor[0]);
            $conn->query("UPDATE doctors SET is_active = 1 WHERE name = '$nameEsc'");
        }
    }
}

?>
