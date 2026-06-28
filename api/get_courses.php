<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$keyword = trim($_GET['keyword'] ?? '');
$teacherId = $_GET['teacher_id'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 25;
$offset = ($page - 1) * $limit;

$where = ['c.status = 1'];
$params = [];

if ($keyword) {
    $where[] = "c.name LIKE ?";
    $params[] = "%$keyword%";
}
if ($teacherId) {
    $where[] = "c.teacher_id = ?";
    $params[] = intval($teacherId);
}

$whereSql = "WHERE " . implode(' AND ', $where);

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['error' => 'Database error', 'message' => '鏁版嵁搴撹繛鎺ュけ璐ワ紝璇锋鏌?config.php 涓殑 DB_USER/DB_PASS 鎴栬繍琛?/check.php 鑷', 'db_error' => $GLOBALS['DB_LAST_ERROR'] ?? '']);
    exit;
}

// Total
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM courses c $whereSql");
$countStmt->execute($params);
$total = intval($countStmt->fetchColumn());

// Data
$sql = "SELECT c.*, t.name as teacher_name
        FROM courses c
        LEFT JOIN teachers t ON c.teacher_id = t.id
        $whereSql
        ORDER BY c.created_at DESC
        LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$courses = $stmt->fetchAll();

echo json_encode([
    'total' => $total,
    'page' => $page,
    'limit' => $limit,
    'data' => $courses
]);
?>
