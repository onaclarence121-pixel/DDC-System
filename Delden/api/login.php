<?php
require __DIR__ . '/config.php';
header('Content-Type: application/json');

function reply($code, $ok, $message, $extra = []) {
    http_response_code($code);
    echo json_encode(array_merge(['ok' => $ok, 'message' => $message], $extra));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405, false, 'Method not allowed.');

$in       = json_decode(file_get_contents('php://input'), true) ?: [];
$username = trim($in['username'] ?? '');
$password = $in['password'] ?? '';

if ($username === '' || $password === '') reply(400, false, 'Username and password are required.');

$stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$user = $stmt->fetch();

// Temporary lockout check
if ($user && $user['locked_until'] && strtotime($user['locked_until']) > time()) {
    $mins = ceil((strtotime($user['locked_until']) - time()) / 60);
    reply(429, false, "Too many failed attempts. Try again in $mins minute(s).");
}

$valid = $user && $user['is_active'] && password_verify($password, $user['password_hash']);

if (!$valid) {
    if ($user) {
        $attempts = $user['failed_attempts'] + 1;
        $lock     = null;
        if ($attempts >= 5) {                       // lock for 15 minutes after 5 failures
            $lock     = date('Y-m-d H:i:s', time() + 900);
            $attempts = 0;
        }
        $pdo->prepare('UPDATE users SET failed_attempts = ?, locked_until = ? WHERE id = ?')
            ->execute([$attempts, $lock, $user['id']]);
    }
    reply(401, false, 'Invalid username or password.');   // same message either way
}

// Success
$pdo->prepare('UPDATE users SET failed_attempts = 0, locked_until = NULL, last_login = ? WHERE id = ?')
    ->execute([date('Y-m-d H:i:s'), $user['id']]);

session_regenerate_id(true);
$_SESSION['user_id']   = $user['id'];
$_SESSION['username']  = $user['username'];
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['role']      = $user['role'];

reply(200, true, 'Login successful.', ['redirect' => ddc_home_for($user['role']), 'role' => $user['role']]);