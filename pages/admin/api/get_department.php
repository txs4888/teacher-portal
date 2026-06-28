<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    echo json_encode(['error' => 'Invalid ID']);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['error' => 'Database error', 'message' => '数据库连接失败，请检查 config.php 中的 DB_USER/DB_PASS 或运行 /check.php 自检', 'db_error' => $GLOBALS['DB_LAST_ERROR'] ?? '']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM departments WHERE id = ?");
$stmt->execute([$id]);
$dept = $stmt->fetch();
if ($dept) {
    echo json_encode($dept);
} else {
    echo json_encode(['error' => 'Not found']);
}
?>