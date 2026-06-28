<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['error' => 'Database error', 'message' => '鏁版嵁搴撹繛鎺ュけ璐ワ紝璇锋鏌?config.php 涓殑 DB_USER/DB_PASS 鎴栬繍琛?/check.php 鑷', 'db_error' => $GLOBALS['DB_LAST_ERROR'] ?? '']);
    exit;
}

$keyword = $_GET['keyword'] ?? '';
$action = $_GET['action'] ?? '';
$targetType = $_GET['target_type'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$where = [];
$params = [];

if ($keyword) {
    $where[] = "(real_name LIKE ? OR username LIKE ? OR target_name LIKE ? OR description LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}
if ($action) {
    $where[] = "action = ?";
    $params[] = $action;
}
if ($targetType) {
    $where[] = "target_type = ?";
    $params[] = $targetType;
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Total
$countSql = "SELECT COUNT(*) FROM operation_logs $whereSql";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$total = intval($stmt->fetchColumn());

// Data
$sql = "SELECT * FROM operation_logs $whereSql ORDER BY id DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

echo json_encode([
    'total' => $total,
    'page' => $page,
    'limit' => $limit,
    'data' => $logs
]);
?>
