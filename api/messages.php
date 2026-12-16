<?php
require_once __DIR__ . '/api_helper.php';

requireAdminAuth();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $res = $conn->query("SELECT id, name, email, message, is_read, created_at FROM messages ORDER BY id DESC LIMIT 50");
        $items = [];
        while ($res && ($row = $res->fetch_assoc())) {
            $row['id'] = (int)$row['id'];
            $row['is_read'] = (int)$row['is_read'];
            $items[] = $row;
        }
        sendSuccess('Messages retrieved', $items);
        break;

    case 'PUT':
        $data = getJsonInput();
        $id = isset($data['id']) ? (int)$data['id'] : 0;
        $isRead = !empty($data['is_read']) ? 1 : 0;

        if (!$id) {
            sendError('Valid message ID is required.');
        }

        $stmt = $conn->prepare("UPDATE messages SET is_read = ? WHERE id = ?");
        $stmt->bind_param('ii', $isRead, $id);
        if ($stmt->execute()) {
            $stmt->close();
            sendSuccess('Message status updated', ['id' => $id, 'is_read' => $isRead]);
        } else {
            sendError('Failed to update message.', 500);
        }
        break;

    case 'DELETE':
        $data = getJsonInput();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($data['id']) ? (int)$data['id'] : 0);
        if (!$id) {
            sendError('Valid message ID is required.');
        }

        $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            $stmt->close();
            sendSuccess('Message deleted', ['id' => $id]);
        } else {
            sendError('Failed to delete message.', 500);
        }
        break;

    default:
        sendError('Method not allowed', 405);
}
