<?php
/**
 * Shared API Helper & Session Authentication Utilities
 */

require_once __DIR__ . '/../auth_bootstrap.php';

if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
}

if (!isset($_SERVER['REQUEST_METHOD'])) {
    $_SERVER['REQUEST_METHOD'] = 'GET';
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit();
}

function getJsonInput() {
    $input = file_get_contents('php://input');
    if (!empty($input)) {
        $decoded = json_decode($input, true);
        if (is_array($decoded)) {
            return $decoded;
        }
    }
    return $_POST;
}

function sendJson($data, $statusCode = 200) {
    if (!headers_sent()) {
        http_response_code($statusCode);
    }
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}

function sendError($message, $statusCode = 400) {
    sendJson(['success' => false, 'error' => $message], $statusCode);
}

function sendSuccess($message = 'Success', $data = null, $statusCode = 200) {
    $response = ['success' => true, 'message' => $message];
    if ($data !== null) {
        $response['data'] = $data;
    }
    sendJson($response, $statusCode);
}

function requireAdminAuth() {
    if (!isAdminAuthenticated()) {
        sendError('Authentication required. Please log in to the Admin CMS.', 401);
    }
}

function isValidHttpUrl($url) {
    if ($url === '') {
        return true;
    }
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }
    $scheme = strtolower((string)parse_url($url, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https'], true);
}

function isValidAssetOrHttpUrl($value) {
    if ($value === '') {
        return true;
    }
    if (preg_match('#^https?://#i', $value)) {
        return isValidHttpUrl($value);
    }
    if (strpos($value, '..') !== false || strpos($value, ':') !== false) {
        return false;
    }
    return (bool)preg_match('#^[a-zA-Z0-9_./-]+$#', $value);
}
