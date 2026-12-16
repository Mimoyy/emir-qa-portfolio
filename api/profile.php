<?php
require_once __DIR__ . '/api_helper.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $res = $conn->query("SELECT * FROM profile WHERE id = 1");
        if ($res && $res->num_rows > 0) {
            sendSuccess('Profile loaded', $res->fetch_assoc());
        } else {
            sendError('Profile not found', 404);
        }
        break;

    case 'POST':
    case 'PUT':
        requireAdminAuth();
        $data = getJsonInput();

        $brand_handle = trim($data['brand_handle'] ?? 'EMIR.qa');
        $name = trim($data['name'] ?? '');
        $title = trim($data['title'] ?? '');
        $status = trim($data['status'] ?? 'System Status: Online');
        $hero_description = trim($data['hero_description'] ?? '');
        $bio_who = trim($data['bio_who'] ?? '');
        $bio_vision = trim($data['bio_vision'] ?? '');
        $email = trim($data['email'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $location = trim($data['location'] ?? '');
        $github_url = trim($data['github_url'] ?? '');
        $linkedin_url = trim($data['linkedin_url'] ?? '');
        $avatar_url = trim($data['avatar_url'] ?? 'img/profile.jpg');

        if ($name === '' || $title === '' || $email === '') {
            sendError('Name, headline title, and email are required.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            sendError('Please enter a valid email address.');
        }
        if (!isValidHttpUrl($github_url) || !isValidHttpUrl($linkedin_url)) {
            sendError('Social URLs must start with http:// or https://.');
        }
        if (!isValidAssetOrHttpUrl($avatar_url)) {
            sendError('Avatar URL must be a valid http(s) URL or relative img/ path.');
        }

        $stmt = $conn->prepare("
            UPDATE profile
            SET brand_handle = ?, name = ?, title = ?, status = ?, hero_description = ?,
                bio_who = ?, bio_vision = ?, email = ?, phone = ?, location = ?,
                github_url = ?, linkedin_url = ?, avatar_url = ?
            WHERE id = 1
        ");
        $stmt->bind_param(
            'sssssssssssss',
            $brand_handle, $name, $title, $status, $hero_description,
            $bio_who, $bio_vision, $email, $phone, $location,
            $github_url, $linkedin_url, $avatar_url
        );

        if ($stmt->execute()) {
            $stmt->close();
            $res = $conn->query("SELECT * FROM profile WHERE id = 1");
            sendSuccess('Profile updated successfully', $res->fetch_assoc());
        } else {
            sendError('Failed to update profile.', 500);
        }
        break;

    default:
        sendError('Method not allowed', 405);
}
