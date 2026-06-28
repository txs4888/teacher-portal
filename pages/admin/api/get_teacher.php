<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['error' => 'Database error', 'message' => '数据库连接失败，请检查 config.php 中的 DB_USER/DB_PASS 或运行 /check.php 自检', 'db_error' => $GLOBALS['DB_LAST_ERROR'] ?? '']);
    exit;
}

$stmt = $pdo->prepare("SELECT t.*, d.name as department_name FROM teachers t LEFT JOIN departments d ON t.department_id = d.id WHERE t.id = ?");
$stmt->execute([$id]);
$teacher = $stmt->fetch();

if ($teacher) {
    echo json_encode($teacher);
} else {
    echo json_encode(['error' => 'Teacher not found']);
}
?>