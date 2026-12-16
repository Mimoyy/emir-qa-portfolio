<?php
require_once __DIR__ . '/api_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('Method not allowed', 405);
}

$data = getJsonInput();

// Simple honeypot trap against automated bots
if (!empty($data['website'])) {
    sendSuccess('Message transmitted successfully! I will get back to you shortly.');
}

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$message = trim($data['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    sendError('All fields (name, email, message) are required.');
}

if (mb_strlen($name) > 120 || mb_strlen($email) > 120 || mb_strlen($message) > 3000) {
    sendError('Input exceeds maximum allowed length.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendError('Please provide a valid email address.');
}

$stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param('sss', $name, $email, $message);

if ($stmt->execute()) {
    $insertId = (int)$stmt->insert_id;
    $stmt->close();
    sendSuccess('Message transmitted successfully! Thank you for reaching out.', ['id' => $insertId], 201);
} else {
    sendError('Failed to transmit message. Please try again later.', 500);
}
