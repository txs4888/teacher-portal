<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$page = max(1, intval($_GET['page'] ?? 1));
$limit = 25;
$offset = ($page - 1) * $limit;

$keyword = trim($_GET['keyword'] ?? '');
$departmentId = $_GET['department_id'] ?? '';
$title = $_GET['title'] ?? '';

$where = ['t.status = 1'];
$params = [];

if ($keyword) {
    $where[] = "(t.name LIKE ? OR t.research_area LIKE ?)";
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
    echo json_encode(['error' => 'Database error', 'message' => '数据库连接失败，请检查 config.php 中的 DB_USER/DB_PASS 或运行 /check.php 自检', 'db_error' => $GLOBALS['DB_LAST_ERROR'] ?? '']);
    exit;
}

try {
    $countStmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM teachers t $whereSql");
    $countStmt->execute($params);
    $total = intval($countStmt->fetch()['cnt']);

    $dataStmt = $pdo->prepare("
        SELECT t.*, d.name as department_name
        FROM teachers t
        LEFT JOIN departments d ON t.department_id = d.id
        $whereSql
        ORDER BY t.created_at DESC
        LIMIT $limit OFFSET $offset
    ");
    $dataStmt->execute($params);
    $teachers = $dataStmt->fetchAll();

    echo json_encode([
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'data' => $teachers
    ]);
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode(['error' => 'Server error']);
}
?>