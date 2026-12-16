<?php
/**
 * Stateless Signed-Cookie Auth Bootstrap
 * Works reliably on both local XAMPP and serverless Vercel PHP runtimes.
 */

require_once __DIR__ . '/db.php';

define('AUTH_COOKIE_NAME', 'emir_cms_auth');
define('AUTH_TOKEN_TTL', 60 * 60 * 24 * 7); // 7 days

function getAuthSecret() {
    $envSecret = getenv('APP_SECRET');
    if ($envSecret && strlen($envSecret) >= 16) {
        return $envSecret;
    }
    $host = getenv('DB_HOST') ?: 'localhost';
    $name = getenv('DB_NAME') ?: 'portfolio_db';
    $user = getenv('DB_USER') ?: 'root';
    return hash('sha256', "emir-qa-portfolio|$host|$name|$user|v2");
}

function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode($data) {
    $remainder = strlen($data) % 4;
    if ($remainder) {
        $data .= str_repeat('=', 4 - $remainder);
    }
    return base64_decode(strtr($data, '-_', '+/'));
}

function createAuthToken($userId, $username) {
    $payload = json_encode([
        'uid' => (int)$userId,
        'u' => (string)$username,
        'exp' => time() + AUTH_TOKEN_TTL
    ]);
    $encoded = base64UrlEncode($payload);
    $sig = base64UrlEncode(hash_hmac('sha256', $encoded, getAuthSecret(), true));
    return $encoded . '.' . $sig;
}

function verifyAuthToken($token) {
    if (!is_string($token) || strpos($token, '.') === false) {
        return null;
    }
    [$encoded, $sig] = explode('.', $token, 2);
    $expectedSig = base64UrlEncode(hash_hmac('sha256', $encoded, getAuthSecret(), true));
    if (!hash_equals($expectedSig, $sig)) {
        return null;
    }
    $decoded = json_decode(base64UrlDecode($encoded), true);
    if (!is_array($decoded) || empty($decoded['uid']) || empty($decoded['u']) || empty($decoded['exp'])) {
        return null;
    }
    if ((int)$decoded['exp'] < time()) {
        return null;
    }
    return $decoded;
}

function getAuthenticatedAdmin() {
    static $cached = false;
    static $adminData = null;

    if ($cached) {
        return $adminData;
    }
    $cached = true;

    $token = $_COOKIE[AUTH_COOKIE_NAME] ?? '';
    $payload = verifyAuthToken($token);
    if ($payload) {
        $adminData = [
            'id' => (int)$payload['uid'],
            'username' => (string)$payload['u']
        ];
    }
    return $adminData;
}

function isAdminAuthenticated() {
    return getAuthenticatedAdmin() !== null;
}

function setAuthCookie($userId, $username) {
    $token = createAuthToken($userId, $username);
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    setcookie(AUTH_COOKIE_NAME, $token, [
        'expires' => time() + AUTH_TOKEN_TTL,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    $_COOKIE[AUTH_COOKIE_NAME] = $token;
}

function clearAuthCookie() {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    setcookie(AUTH_COOKIE_NAME, '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    unset($_COOKIE[AUTH_COOKIE_NAME]);
}

/**
 * Seed default admin user on first run if admin_users table is empty.
 * Default credentials (documented in README.md): admin / emir1234
 */
function ensureDefaultAdmin($conn) {
    $res = $conn->query("SELECT COUNT(*) AS cnt FROM admin_users");
    if ($res) {
        $row = $res->fetch_assoc();
        if ((int)$row['cnt'] === 0) {
            $defaultUser = 'admin';
            $defaultHash = password_hash('emir1234', PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)");
            if ($stmt) {
                $stmt->bind_param('ss', $defaultUser, $defaultHash);
                $stmt->execute();
                $stmt->close();
            }
        }
    }
}
