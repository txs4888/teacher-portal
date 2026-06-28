<?php
/**
 * 一键审核接口
 *   POST  /pages/admin/api/approve_user.php
 *   参数:  id        - 用户 ID（必填）
 *         action    - approve（通过）| reject（拒绝/禁用）| pending（重新置为待审）
 *
 *   返回 JSON: { success: bool, message: string, new_status: int }
 *
 * 仅管理员可调用。操作会写入 operation_logs。
 */
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['success' => false, 'message' => '数据库连接失败']);
    exit;
}

$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
$action = trim($_POST['action'] ?? $_GET['action'] ?? 'approve');

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => '用户 ID 无效']);
    exit;
}

// 状态映射
$actionMap = [
    'approve' => ['status' => 1, 'label' => '通过审核', 'op' => 'approve'],
    'reject'  => ['status' => 0, 'label' => '拒绝（保持待审）', 'op' => 'reject'],
    'disable' => ['status' => 0, 'label' => '禁用账号', 'op' => 'disable'],
    'enable'  => ['status' => 1, 'label' => '启用账号', 'op' => 'enable'],
];

if (!isset($actionMap[$action])) {
    echo json_encode(['success' => false, 'message' => '无效的操作类型']);
    exit;
}

$target = $actionMap[$action];

try {
    // 取用户信息
    $stmt = $pdo->prepare("SELECT id, username, real_name, role, status FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(['success' => false, 'message' => '用户不存在']);
        exit;
    }

    // 防止禁用自己
    if ($action === 'disable' && intval($user['id']) === intval($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => '不能禁用自己']);
        exit;
    }

    // 防止管理员账号被审核流误改
    if ($user['role'] === 'admin' && in_array($action, ['approve', 'reject'], true)) {
        echo json_encode(['success' => false, 'message' => '管理员账号无需审核']);
        exit;
    }

    $oldStatus = intval($user['status']);

    // 更新状态
    $upd = $pdo->prepare("UPDATE users SET status = ?, updated_at = NOW() WHERE id = ?");
    $upd->execute([$target['status'], $id]);

    // 写日志
    $statusLabel = [0 => '待审核/禁用', 1 => '已激活'];
    $logDesc = sprintf(
        '%s: %s(%s) [状态: %s → %s]',
        $target['label'],
        $user['real_name'],
        $user['username'],
        $statusLabel[$oldStatus] ?? $oldStatus,
        $statusLabel[$target['status']] ?? $target['status']
    );
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);
    $log = $pdo->prepare("INSERT INTO operation_logs (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, 'user', ?, ?, ?, ?, ?)");
    $log->execute([
        $_SESSION['user_id'], $_SESSION['username'], $_SESSION['real_name'], $_SESSION['role'],
        $target['op'], $id, $user['real_name'], $logDesc, $ip, $ua
    ]);

    echo json_encode([
        'success' => true,
        'message' => $target['label'] . '成功',
        'new_status' => $target['status']
    ]);

} catch (Exception $e) {
    error_log('[approve_user] ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => '操作失败：' . $e->getMessage()]);
}
?>