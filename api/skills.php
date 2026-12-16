<?php
require_once __DIR__ . '/api_helper.php';

$method = $_SERVER['REQUEST_METHOD'];

function resolveCategoryId($conn, $categoryName) {
    $clean = strtoupper(trim($categoryName));
    if ($clean === '') {
        $clean = 'QA & SOFTWARE TESTING';
    }

    $stmt = $conn->prepare("SELECT id FROM skill_categories WHERE name = ? LIMIT 1");
    $stmt->bind_param('s', $clean);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        return (int)$row['id'];
    }

    $maxRes = $conn->query("SELECT COALESCE(MAX(sort_order), 0) + 1 AS next_order FROM skill_categories");
    $nextOrder = $maxRes ? (int)$maxRes->fetch_assoc()['next_order'] : 1;

    $ins = $conn->prepare("INSERT INTO skill_categories (name, sort_order) VALUES (?, ?)");
    $ins->bind_param('si', $clean, $nextOrder);
    $ins->execute();
    $newId = (int)$ins->insert_id;
    $ins->close();
    return $newId;
}

switch ($method) {
    case 'GET':
        if (isset($_GET['categories'])) {
            $catRes = $conn->query("SELECT id, name, sort_order FROM skill_categories ORDER BY sort_order ASC, id ASC");
            $categories = [];
            while ($catRes && ($r = $catRes->fetch_assoc())) {
                $categories[] = $r;
            }
            sendSuccess('Skill categories retrieved', $categories);
        }

        $category = $_GET['category'] ?? null;
        if ($category !== null && trim($category) !== '') {
            $stmt = $conn->prepare("SELECT * FROM v_skills_with_categories WHERE category = ?");
            $catVal = trim($category);
            $stmt->bind_param('s', $catVal);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $conn->query("SELECT * FROM v_skills_with_categories");
        }

        $skills = [];
        while ($result && ($row = $result->fetch_assoc())) {
            $skills[] = $row;
        }
        sendSuccess('Skills retrieved successfully', $skills);
        break;

    case 'POST':
        requireAdminAuth();
        $data = getJsonInput();
        $name = trim($data['name'] ?? '');
        $category = trim($data['category'] ?? 'QA & SOFTWARE TESTING');
        $icon = trim($data['icon'] ?? '');
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($name === '') {
            sendError('Skill name is required.');
        }

        $categoryId = isset($data['category_id']) && (int)$data['category_id'] > 0
            ? (int)$data['category_id']
            : resolveCategoryId($conn, $category);

        $stmt = $conn->prepare("INSERT INTO skills (category_id, name, icon, sort_order) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('issi', $categoryId, $name, $icon, $sort_order);

        if ($stmt->execute()) {
            $newId = (int)$stmt->insert_id;
            $stmt->close();
            $fetch = $conn->prepare("SELECT * FROM v_skills_with_categories WHERE id = ?");
            $fetch->bind_param('i', $newId);
            $fetch->execute();
            $created = $fetch->get_result()->fetch_assoc();
            $fetch->close();
            sendSuccess('Skill created successfully', $created, 201);
        } else {
            $errCode = $conn->errno;
            $stmt->close();
            if ($errCode === 1062) {
                sendError('This skill already exists in that category.', 409);
            }
            sendError('Failed to create skill.', 500);
        }
        break;

    case 'PUT':
        requireAdminAuth();
        $data = getJsonInput();
        $id = isset($data['id']) ? (int)$data['id'] : 0;
        if (!$id) {
            sendError('Valid skill ID is required.');
        }

        $name = trim($data['name'] ?? '');
        $category = trim($data['category'] ?? '');
        $icon = trim($data['icon'] ?? '');
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($name === '') {
            sendError('Skill name cannot be empty.');
        }

        $categoryId = isset($data['category_id']) && (int)$data['category_id'] > 0
            ? (int)$data['category_id']
            : resolveCategoryId($conn, $category);

        $stmt = $conn->prepare("UPDATE skills SET category_id = ?, name = ?, icon = ?, sort_order = ? WHERE id = ?");
        $stmt->bind_param('issii', $categoryId, $name, $icon, $sort_order, $id);

        if ($stmt->execute()) {
            $stmt->close();
            $fetch = $conn->prepare("SELECT * FROM v_skills_with_categories WHERE id = ?");
            $fetch->bind_param('i', $id);
            $fetch->execute();
            $updated = $fetch->get_result()->fetch_assoc();
            $fetch->close();
            sendSuccess('Skill updated successfully', $updated);
        } else {
            sendError('Failed to update skill.', 500);
        }
        break;

    case 'DELETE':
        requireAdminAuth();
        $data = getJsonInput();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($data['id']) ? (int)$data['id'] : 0);
        if (!$id) {
            sendError('Valid skill ID is required for deletion.');
        }

        $stmt = $conn->prepare("DELETE FROM skills WHERE id = ?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            $stmt->close();
            sendSuccess('Skill deleted successfully', ['id' => $id]);
        } else {
            sendError('Failed to delete skill.', 500);
        }
        break;

    default:
        sendError('Method not allowed', 405);
}
