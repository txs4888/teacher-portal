<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

$stmt = $pdo->prepare("SELECT name FROM teachers WHERE id = ?");
$stmt->execute([$id]);
$teacher = $stmt->fetch();
$teacherName = $teacher ? $teacher['name'] : '';

try {
    $stmt = $pdo->prepare("DELETE FROM teachers WHERE id = ?");
    $stmt->execute([$id]);
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);
    $log = $pdo->prepare("INSERT INTO operation_logs (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent) VALUES (?, ?, ?, ?, 'delete', 'teacher', ?, ?, ?, ?, ?)");
    $log->execute([$_SESSION['user_id'], $_SESSION['username'], $_SESSION['real_name'], $_SESSION['role'], $id, $teacherName, '删除教师: ' . $teacherName, $ip, $ua]);
    echo json_encode(['success' => true, 'message' => 'Deleted successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Delete failed']);
}
?>