<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$id = intval($_POST['id'] ?? 0);
if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

if ($id == $_SESSION['user_id']) {
    echo json_encode(['success' => false, 'message' => '不能删除自己的账号']);
    exit;
}

$stmt = $pdo->prepare("SELECT username, real_name FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
$userName = $user ? $user['real_name'] : '';

try {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);
    $log = $pdo->prepare("INSERT INTO operation_logs (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent) VALUES (?, ?, ?, ?, 'delete', 'user', ?, ?, ?, ?, ?)");
    $log->execute([$_SESSION['user_id'], $_SESSION['username'], $_SESSION['real_name'], $_SESSION['role'], $id, $userName, '删除用户: ' . $userName, $ip, $ua]);
    echo json_encode(['success' => true, 'message' => '删除成功']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '删除失败']);
}
?>