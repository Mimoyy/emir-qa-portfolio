<?php
require_once __DIR__ . '/api_helper.php';

ensureDefaultAdmin($conn);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $admin = getAuthenticatedAdmin();
    sendSuccess('Session status', [
        'authenticated' => $admin !== null,
        'username' => $admin['username'] ?? null
    ]);
}

if ($method !== 'POST') {
    sendError('Method not allowed', 405);
}

$data = getJsonInput();
$action = trim($data['action'] ?? 'login');

switch ($action) {
    case 'login':
        $username = trim($data['username'] ?? '');
        $password = (string)($data['password'] ?? '');

        if ($username === '' || $password === '') {
            sendError('Username and password are required.');
        }

        $stmt = $conn->prepare("SELECT id, username, password_hash FROM admin_users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            sendError('Invalid username or password.', 401);
        }

        setAuthCookie((int)$user['id'], $user['username']);

        sendSuccess('Login successful', [
            'authenticated' => true,
            'username' => $user['username']
        ]);
        break;

    case 'logout':
        clearAuthCookie();
        sendSuccess('Logged out successfully', ['authenticated' => false]);
        break;

    case 'change_password':
        requireAdminAuth();
        $admin = getAuthenticatedAdmin();
        $currentPassword = (string)($data['current_password'] ?? '');
        $newPassword = (string)($data['new_password'] ?? '');

        if ($currentPassword === '' || strlen($newPassword) < 6) {
            sendError('Current password is required and new password must be at least 6 characters.');
        }

        $userId = (int)$admin['id'];
        $stmt = $conn->prepare("SELECT password_hash FROM admin_users WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            sendError('Current password is incorrect.', 403);
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $updateStmt = $conn->prepare("UPDATE admin_users SET password_hash = ? WHERE id = ?");
        $updateStmt->bind_param('si', $newHash, $userId);
        if ($updateStmt->execute()) {
            $updateStmt->close();
            sendSuccess('Password updated successfully.');
        } else {
            sendError('Failed to update password.', 500);
        }
        break;

    default:
        sendError('Unknown auth action.', 400);
}
