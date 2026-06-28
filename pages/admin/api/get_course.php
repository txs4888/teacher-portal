<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['error' => 'Database error', 'message' => '数据库连接失败，请检查 config.php 中的 DB_USER/DB_PASS 或运行 /check.php 自检', 'db_error' => $GLOBALS['DB_LAST_ERROR'] ?? '']);
    exit;
}

$stmt = $pdo->prepare("SELECT c.*, t.name as teacher_name FROM courses c LEFT JOIN teachers t ON c.teacher_id = t.id WHERE c.id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch();

if ($course) {
    echo json_encode($course);
} else {
    echo json_encode(['error' => 'Course not found']);
}
?>