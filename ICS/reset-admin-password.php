<?php
declare(strict_types=1);

/*
 * CLI-only disaster recovery: reset an existing account's primary
 * password and clear its login lockout counters. The Super Admin
 * second password (if set) is NOT changed.
 *
 * Usage:
 *   php reset-admin-password.php <username> <new-password>
 *
 * Run it yourself on the server/XAMPP machine — never share the new
 * password in chat or commit it anywhere.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

date_default_timezone_set('Asia/Manila');
require_once __DIR__ . '/store.php';

$args = array_slice($argv ?? [], 1);
$username = trim((string)($args[0] ?? ''));
$newPassword = (string)($args[1] ?? '');

if ($username === '' || $newPassword === '' || strlen($newPassword) > 4096) {
    fwrite(STDERR, "Usage: php reset-admin-password.php <username> <new-password>\n");
    exit(2);
}

try {
    fb_ping();
    $user = store_find_user_by_username($username);
    if ($user === null) {
        fwrite(STDERR, "No user named '$username' (case-insensitive lookup also failed).\n");
        exit(1);
    }
    store_update_user((string)$user['id'], [
        'password' => password_hash($newPassword, PASSWORD_DEFAULT),
        'login_failed_attempts' => 0,
        'login_locked_until' => null,
        'super_admin_failed_attempts' => 0,
        'super_admin_locked_until' => null,
    ]);
    echo "Password reset for {$user['username']} ({$user['role']}); lockout counters cleared.\n";
    echo "Sign in with the new password" . (($user['role'] ?? '') === 'Super Admin'
        ? ", then complete the Super Admin second-password step as usual.\n"
        : ".\n");
} catch (Throwable $e) {
    fwrite(STDERR, 'Reset failed: ' . $e->getMessage() . "\n");
    exit(1);
}
