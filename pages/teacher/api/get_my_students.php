<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['error' => 'Database error']);
    exit;
}

// Get teacher id
$stmt = $pdo->prepare("SELECT id FROM teachers WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$teacher = $stmt->fetch();

if (!$teacher) {
    echo json_encode(['error' => 'Teacher not found']);
    exit;
}

$keyword = $_GET['keyword'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$where = [];
$params = [$teacher['id']];

if ($keyword) {
    $where[] = "(u.real_name LIKE ? OR u.email LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}

$whereSql = $where ? 'AND ' . implode(' AND ', $where) : '';

// Total
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM favorites f JOIN users u ON f.student_id = u.id WHERE f.teacher_id = ? $whereSql");
$countStmt->execute($params);
$total = intval($countStmt->fetchColumn());

// Data
$sql = "SELECT f.id, f.remark, f.created_at, u.id as user_id, u.username, u.real_name, u.email, u.phone, u.avatar
        FROM favorites f
        JOIN users u ON f.student_id = u.id
        WHERE f.teacher_id = ? $whereSql
        ORDER BY f.created_at DESC
        LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

echo json_encode([
    'total' => $total,
    'page' => $page,
    'limit' => $limit,
    'teacher_id' => $teacher['id'],
    'data' => $students
]);
?>