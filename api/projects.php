<?php
require_once __DIR__ . '/api_helper.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        if ($id) {
            $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($row) {
                sendSuccess('Project found', $row);
            } else {
                sendError('Project not found', 404);
            }
        } else {
            $sql = isAdminAuthenticated()
                ? "SELECT * FROM projects ORDER BY sort_order ASC, id DESC"
                : "SELECT * FROM projects WHERE status = 'published' ORDER BY sort_order ASC, id DESC";
            $result = $conn->query($sql);
            $projects = [];
            while ($result && ($row = $result->fetch_assoc())) {
                $projects[] = $row;
            }
            sendSuccess('Projects retrieved successfully', $projects);
        }
        break;

    case 'POST':
        requireAdminAuth();
        $data = getJsonInput();
        $title = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');
        $image_url = trim($data['image_url'] ?? '');
        $tags = trim($data['tags'] ?? '');
        $github_url = trim($data['github_url'] ?? '');
        $demo_url = trim($data['demo_url'] ?? '');
        $status = ($data['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($title === '' || $description === '') {
            sendError('Project title and description are required.');
        }
        if (!isValidHttpUrl($github_url) || !isValidHttpUrl($demo_url)) {
            sendError('Repository and Demo URLs must start with http:// or https://.');
        }
        if (!isValidAssetOrHttpUrl($image_url)) {
            sendError('Image URL must be an http(s) URL or a clean relative img/ path.');
        }

        $stmt = $conn->prepare("
            INSERT INTO projects (title, description, image_url, tags, github_url, demo_url, status, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param('sssssssi', $title, $description, $image_url, $tags, $github_url, $demo_url, $status, $sort_order);

        if ($stmt->execute()) {
            $newId = (int)$stmt->insert_id;
            $stmt->close();
            $fetch = $conn->prepare("SELECT * FROM projects WHERE id = ?");
            $fetch->bind_param('i', $newId);
            $fetch->execute();
            $created = $fetch->get_result()->fetch_assoc();
            $fetch->close();
            sendSuccess('Project created successfully', $created, 201);
        } else {
            sendError('Failed to create project.', 500);
        }
        break;

    case 'PUT':
        requireAdminAuth();
        $data = getJsonInput();
        $id = isset($data['id']) ? (int)$data['id'] : 0;
        if (!$id) {
            sendError('Valid project ID is required.');
        }

        $title = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');
        $image_url = trim($data['image_url'] ?? '');
        $tags = trim($data['tags'] ?? '');
        $github_url = trim($data['github_url'] ?? '');
        $demo_url = trim($data['demo_url'] ?? '');
        $status = ($data['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($title === '' || $description === '') {
            sendError('Project title and description cannot be empty.');
        }
        if (!isValidHttpUrl($github_url) || !isValidHttpUrl($demo_url)) {
            sendError('Repository and Demo URLs must start with http:// or https://.');
        }
        if (!isValidAssetOrHttpUrl($image_url)) {
            sendError('Image URL must be an http(s) URL or a clean relative img/ path.');
        }

        $stmt = $conn->prepare("
            UPDATE projects
            SET title = ?, description = ?, image_url = ?, tags = ?, github_url = ?, demo_url = ?, status = ?, sort_order = ?
            WHERE id = ?
        ");
        $stmt->bind_param('sssssssii', $title, $description, $image_url, $tags, $github_url, $demo_url, $status, $sort_order, $id);

        if ($stmt->execute()) {
            $stmt->close();
            $fetch = $conn->prepare("SELECT * FROM projects WHERE id = ?");
            $fetch->bind_param('i', $id);
            $fetch->execute();
            $updated = $fetch->get_result()->fetch_assoc();
            $fetch->close();
            sendSuccess('Project updated successfully', $updated);
        } else {
            sendError('Failed to update project.', 500);
        }
        break;

    case 'DELETE':
        requireAdminAuth();
        $data = getJsonInput();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($data['id']) ? (int)$data['id'] : 0);
        if (!$id) {
            sendError('Valid project ID is required for deletion.');
        }

        $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            $stmt->close();
            sendSuccess('Project deleted successfully', ['id' => $id]);
        } else {
            sendError('Failed to delete project.', 500);
        }
        break;

    default:
        sendError('Method not allowed', 405);
}
