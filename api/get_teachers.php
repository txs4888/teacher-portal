<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

$keyword = trim($_GET['keyword'] ?? '');
$departmentId = $_GET['department_id'] ?? '';
$title = $_GET['title'] ?? '';

$where = ['t.status = 1'];
$params = [];

if ($keyword) {
    $where[] = "(t.name LIKE ? OR t.research_area LIKE ? OR t.introduction LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}
if ($departmentId) {
    $where[] = "t.department_id = ?";
    $params[] = intval($departmentId);
}
if ($title) {
    $where[] = "t.title = ?";
    $params[] = $title;
}

$whereSql = "WHERE " . implode(' AND ', $where);

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode([]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT t.*, d.name as department_name
        FROM teachers t
        LEFT JOIN departments d ON t.department_id = d.id
        $whereSql
        ORDER BY t.name
    ");
    $stmt->execute($params);
    $teachers = $stmt->fetchAll();

    // 检查收藏状态
    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT teacher_id FROM favorites WHERE student_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $favoritedIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
        foreach ($teachers as &$t) {
            $t['is_favorited'] = in_array($t['id'], $favoritedIds);
        }
    }

    echo json_encode($teachers);
} catch (Exception $e) {
    echo json_encode([]);
}
?>
