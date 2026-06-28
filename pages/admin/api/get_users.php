<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['error' => 'Database error', 'message' => '数据库连接失败，请检查 config.php 中的 DB_USER/DB_PASS 或运行 /check.php 自检', 'db_error' => $GLOBALS['DB_LAST_ERROR'] ?? '']);
    exit;
}

$keyword = $_GET['keyword'] ?? '';
$role = $_GET['role'] ?? '';
$status = $_GET['status'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$where = [];
$params = [];
if ($keyword) {
    $where[] = "(username LIKE ? OR real_name LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}
if ($role) {
    $where[] = "role = ?";
    $params[] = $role;
}
if ($status !== '') {
    $where[] = "status = ?";
    $params[] = intval($status);
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Total count
$countSql = "SELECT COUNT(*) FROM users $whereSql";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$total = intval($stmt->fetchColumn());

// Data
// 排序：待审核（status=0）置顶，其余按 id DESC
$sql = "SELECT id, username, real_name, role, email, phone, avatar, status, created_at FROM users $whereSql ORDER BY (status = 0) DESC, id DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

// 同时统计待审核数量，供前端徽章显示
$pendingCount = 0;
try {
    $pendingCount = intval($pdo->query("SELECT COUNT(*) FROM users WHERE status = 0")->fetchColumn());
} catch (Exception $e) { /* ignore */ }

echo json_encode([
    'total' => $total,
    'page' => $page,
    'limit' => $limit,
    'data' => $users,
    'pending_count' => $pendingCount
]);
?>