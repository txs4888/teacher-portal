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
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$realName = trim($_POST['real_name'] ?? '');
$role = trim($_POST['role'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
// status 仅编辑时接受；不提供时保持原状
$statusInput = $_POST['status'] ?? null;

if (empty($username) || empty($realName) || empty($role)) {
    echo json_encode(['success' => false, 'message' => '用户名、姓名、角色不能为空']);
    exit;
}

if (!in_array($role, ['admin', 'teacher', 'student'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid role']);
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);

try {
    if ($id) {
        // 状态校验
        $newStatus = null;
        if ($statusInput !== null && $statusInput !== '') {
            $newStatus = intval($statusInput);
            if (!in_array($newStatus, [0, 1], true)) {
                echo json_encode(['success' => false, 'message' => '状态值非法']);
                exit;
            }
        }

        // 先取旧值，用于日志
        $oldStmt = $pdo->prepare("SELECT username, real_name, role, status FROM users WHERE id = ?");
        $oldStmt->execute([$id]);
        $oldUser = $oldStmt->fetch();
        if (!$oldUser) {
            echo json_encode(['success' => false, 'message' => '用户不存在']);
            exit;
        }

        // 构造 SET 子句
        $sets = ['username = ?', 'real_name = ?', 'role = ?', 'email = ?', 'phone = ?'];
        $vals = [$username, $realName, $role, $email, $phone];
        if ($password) {
            $sets[] = 'password = ?';
            $vals[] = password_hash($password, PASSWORD_DEFAULT);
        }
        if ($newStatus !== null) {
            $sets[] = 'status = ?';
            $vals[] = $newStatus;
        }
        $sets[] = 'updated_at = NOW()';
        $vals[] = $id;

        $sql = "UPDATE users SET " . implode(', ', $sets) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($vals);

        // 日志：记录状态变化（重点）
        $logDesc = '更新用户: ' . $realName . '(' . $username . ')';
        $extraNote = '';
        if ($newStatus !== null && intval($oldUser['status']) !== $newStatus) {
            $statusLabel = [0 => '待审核', 1 => '已激活'];
            $extraNote = ' [状态: ' . ($statusLabel[intval($oldUser['status'])] ?? $oldUser['status'])
                       . ' → ' . ($statusLabel[$newStatus] ?? $newStatus) . ']';
        }
        $log = $pdo->prepare("INSERT INTO operation_logs (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent) VALUES (?, ?, ?, ?, 'update', 'user', ?, ?, ?, ?, ?)");
        $log->execute([$_SESSION['user_id'], $_SESSION['username'], $_SESSION['real_name'], $_SESSION['role'], $id, $realName, $logDesc . $extraNote, $ip, $ua]);
        echo json_encode(['success' => true, 'message' => '更新成功']);
    } else {
        if (empty($password)) {
            echo json_encode(['success' => false, 'message' => '密码不能为空']);
            exit;
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, real_name, role, email, phone) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$username, $hash, $realName, $role, $email, $phone]);
        $newId = $pdo->lastInsertId();
        $log = $pdo->prepare("INSERT INTO operation_logs (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent) VALUES (?, ?, ?, ?, 'create', 'user', ?, ?, ?, ?, ?)");
        $log->execute([$_SESSION['user_id'], $_SESSION['username'], $_SESSION['real_name'], $_SESSION['role'], $newId, $realName, '新增用户: ' . $realName . '(' . $username . ')', $ip, $ua]);
        echo json_encode(['success' => true, 'message' => '添加成功']);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => '操作失败: ' . $e->getMessage()]);
}
?>