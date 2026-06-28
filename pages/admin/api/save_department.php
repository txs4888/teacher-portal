<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

$id = $_POST['id'] ?? '';
$name = trim($_POST['name'] ?? '');
$code = trim($_POST['code'] ?? '');
$description = trim($_POST['description'] ?? '');
$sortOrder = intval($_POST['sort_order'] ?? 0);

if (empty($name)) {
    echo json_encode(['success' => false, 'message' => '院系名称不能为空']);
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);

try {
    if ($id) {
        $stmt = $pdo->prepare("UPDATE departments SET name=?, code=?, description=?, sort_order=? WHERE id=?");
        $stmt->execute([$name, $code, $description, $sortOrder, $id]);
        $log = $pdo->prepare("INSERT INTO operation_logs (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent) VALUES (?, ?, ?, ?, 'update', 'department', ?, ?, ?, ?, ?)");
        $log->execute([$_SESSION['user_id'], $_SESSION['username'], $_SESSION['real_name'], $_SESSION['role'], $id, $name, '更新院系: ' . $name, $ip, $ua]);
        echo json_encode(['success' => true, 'message' => '更新成功']);
    } else {
        $stmt = $pdo->prepare("INSERT INTO departments (name, code, description, sort_order) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $code, $description, $sortOrder]);
        $newId = $pdo->lastInsertId();
        $log = $pdo->prepare("INSERT INTO operation_logs (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent) VALUES (?, ?, ?, ?, 'create', 'department', ?, ?, ?, ?, ?)");
        $log->execute([$_SESSION['user_id'], $_SESSION['username'], $_SESSION['real_name'], $_SESSION['role'], $newId, $name, '新增院系: ' . $name, $ip, $ua]);
        echo json_encode(['success' => true, 'message' => '添加成功']);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => '操作失败']);
}
?>