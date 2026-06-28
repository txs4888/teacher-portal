<?php
require_once '../../config.php';

if (isset($_SESSION['user_id'])) {
    $pdo = getDBConnection();
    if ($pdo) {
        try {
            $logStmt = $pdo->prepare("INSERT INTO operation_log (user_id, action, target_table, detail, ip_address) VALUES (?, '退出系统', 'users', ?, ?)");
            $logStmt->execute([$_SESSION['user_id'], "用户 {$_SESSION['real_name']} 退出系统", $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);
        } catch (Exception $e) {}
    }
}

session_destroy();
header('Location: ../../index.html');
exit;
?>