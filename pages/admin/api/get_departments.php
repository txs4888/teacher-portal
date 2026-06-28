<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['error' => 'Database error', 'message' => '数据库连接失败，请检查 config.php 中的 DB_USER/DB_PASS 或运行 /check.php 自检', 'db_error' => $GLOBALS['DB_LAST_ERROR'] ?? '']);
    exit;
}

$stmt = $pdo->query("SELECT id, name FROM departments ORDER BY sort_order, name");
echo json_encode($stmt->fetchAll());
?>