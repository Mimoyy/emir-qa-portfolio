<?php
require_once __DIR__ . '/api_helper.php';

$method = $_SERVER['REQUEST_METHOD'];
$allowedTypes = ['education', 'experience', 'certification'];

switch ($method) {
    case 'GET':
        $res = $conn->query("SELECT * FROM experiences ORDER BY sort_order ASC, id DESC");
        $items = [];
        while ($res && ($row = $res->fetch_assoc())) {
            $items[] = $row;
        }
        sendSuccess('Experiences retrieved', $items);
        break;

    case 'POST':
        requireAdminAuth();
        $data = getJsonInput();
        $role_title = trim($data['role_title'] ?? '');
        $organization = trim($data['organization'] ?? '');
        $period = trim($data['period'] ?? '');
        $description = trim($data['description'] ?? '');
        $type = in_array(($data['type'] ?? 'experience'), $allowedTypes, true) ? $data['type'] : 'experience';
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($role_title === '' || $organization === '' || $period === '') {
            sendError('Title/Degree, Organization/School, and Period are required.');
        }

        $stmt = $conn->prepare("
            INSERT INTO experiences (role_title, organization, period, description, type, sort_order)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param('sssssi', $role_title, $organization, $period, $description, $type, $sort_order);

        if ($stmt->execute()) {
            $id = (int)$stmt->insert_id;
            $stmt->close();
            $fetch = $conn->prepare("SELECT * FROM experiences WHERE id = ?");
            $fetch->bind_param('i', $id);
            $fetch->execute();
            $created = $fetch->get_result()->fetch_assoc();
            $fetch->close();
            sendSuccess('Entry added successfully', $created, 201);
        } else {
            sendError('Failed to create entry.', 500);
        }
        break;

    case 'PUT':
        requireAdminAuth();
        $data = getJsonInput();
        $id = isset($data['id']) ? (int)$data['id'] : 0;
        if (!$id) {
            sendError('Valid experience ID is required.');
        }

        $role_title = trim($data['role_title'] ?? '');
        $organization = trim($data['organization'] ?? '');
        $period = trim($data['period'] ?? '');
        $description = trim($data['description'] ?? '');
        $type = in_array(($data['type'] ?? 'experience'), $allowedTypes, true) ? $data['type'] : 'experience';
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($role_title === '' || $organization === '' || $period === '') {
            sendError('Title/Degree, Organization/School, and Period are required.');
        }

        $stmt = $conn->prepare("
            UPDATE experiences
            SET role_title = ?, organization = ?, period = ?, description = ?, type = ?, sort_order = ?
            WHERE id = ?
        ");
        $stmt->bind_param('sssssii', $role_title, $organization, $period, $description, $type, $sort_order, $id);

        if ($stmt->execute()) {
            $stmt->close();
            $fetch = $conn->prepare("SELECT * FROM experiences WHERE id = ?");
            $fetch->bind_param('i', $id);
            $fetch->execute();
            $updated = $fetch->get_result()->fetch_assoc();
            $fetch->close();
            sendSuccess('Entry updated successfully', $updated);
        } else {
            sendError('Failed to update entry.', 500);
        }
        break;

    case 'DELETE':
        requireAdminAuth();
        $data = getJsonInput();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($data['id']) ? (int)$data['id'] : 0);
        if (!$id) {
            sendError('Valid experience ID is required.');
        }

        $stmt = $conn->prepare("DELETE FROM experiences WHERE id = ?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            $stmt->close();
            sendSuccess('Entry deleted successfully', ['id' => $id]);
        } else {
            sendError('Failed to delete entry.', 500);
        }
        break;

    default:
        sendError('Method not allowed', 405);
}
