<?php
date_default_timezone_set('Asia/Manila');

$DB_HOST = 'localhost';
$DB_PORT = '5432';
$DB_NAME = 'DDC_db';
$DB_USER = 'ddc_user';
$DB_PASS = '1234567890';   // must match the SQL above

try {
    $pdo = new PDO("pgsql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'message' => 'Database connection failed.']);
    exit;
}

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

/* ── Role routing + page guard ────────────────────────────────────────────
   One place to change which page each role lands on. */
const DDC_ROLE_HOME = [
    'admin'       => 'admin-dashboard.php',
    'accountant'  => 'accountant.php',
    'engineer'    => 'engineer.php',
    'procurement' => 'Procurement.php',
    'executive'   => 'executives.php',
];

function ddc_home_for(string $role): string {
    return DDC_ROLE_HOME[$role] ?? 'index.php';
}

/* Call at the top of every dashboard page.
   - not logged in      -> back to login
   - wrong role         -> sent to their own dashboard
   - admin              -> allowed everywhere (remove the admin check to lock this down) */
function ddc_require_role(array $roles): void {
    if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
    $role = $_SESSION['role'] ?? '';
    if ($role !== 'admin' && !in_array($role, $roles, true)) {
        header('Location: ' . ddc_home_for($role));
        exit;
    }
}