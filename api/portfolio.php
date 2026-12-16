<?php
require_once __DIR__ . '/api_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError('Method not allowed', 405);
}

// 1. Fetch Profile
$profileRes = $conn->query("SELECT * FROM profile WHERE id = 1");
$profile = $profileRes ? $profileRes->fetch_assoc() : null;

// 2. Fetch Skills grouped by normalized Category via SQL View
$skillsRes = $conn->query("SELECT * FROM v_skills_with_categories");
$skillsGrouped = [];
if ($skillsRes) {
    while ($row = $skillsRes->fetch_assoc()) {
        $cat = trim($row['category']);
        if (!isset($skillsGrouped[$cat])) {
            $skillsGrouped[$cat] = [];
        }
        $skillsGrouped[$cat][] = [
            'id' => (int)$row['id'],
            'category_id' => (int)$row['category_id'],
            'name' => $row['name'],
            'category' => $row['category'],
            'icon' => $row['icon'] ?? '',
            'sort_order' => (int)$row['sort_order']
        ];
    }
}

$skillsList = [];
foreach ($skillsGrouped as $category => $items) {
    $skillsList[] = [
        'category' => $category,
        'items' => $items
    ];
}

// 3. Fetch Published Projects
$projectsRes = $conn->query("SELECT * FROM projects WHERE status = 'published' ORDER BY sort_order ASC, id DESC");
$projects = [];
if ($projectsRes) {
    while ($row = $projectsRes->fetch_assoc()) {
        $tagsArray = array_values(array_filter(array_map('trim', explode(',', $row['tags'] ?? ''))));
        $projects[] = [
            'id' => (int)$row['id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'image_url' => $row['image_url'],
            'tags' => $tagsArray,
            'tags_raw' => $row['tags'],
            'github_url' => $row['github_url'],
            'demo_url' => $row['demo_url'],
            'status' => $row['status']
        ];
    }
}

// 4. Fetch Education & Experience Timeline
$experiencesRes = $conn->query("SELECT * FROM experiences ORDER BY sort_order ASC, id DESC");
$experiences = [];
if ($experiencesRes) {
    while ($row = $experiencesRes->fetch_assoc()) {
        $experiences[] = [
            'id' => (int)$row['id'],
            'role_title' => $row['role_title'],
            'organization' => $row['organization'],
            'period' => $row['period'],
            'description' => $row['description'],
            'type' => $row['type'],
            'sort_order' => (int)$row['sort_order']
        ];
    }
}

sendJson([
    'success' => true,
    'data' => [
        'profile' => $profile,
        'skills' => $skillsList,
        'projects' => $projects,
        'experiences' => $experiences
    ]
]);
