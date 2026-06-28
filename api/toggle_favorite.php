<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit;
}

$teacherId = isset($_GET['teacher_id']) ? intval($_GET['teacher_id']) : 0;

if (!$teacherId) {
    echo json_encode(['success' => false, 'message' => 'Invalid teacher']);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

try {
    // 检查是否已收藏
    $stmt = $pdo->prepare("SELECT id FROM favorites WHERE student_id = ? AND teacher_id = ?");
    $stmt->execute([$_SESSION['user_id'], $teacherId]);
    $existing = $stmt->fetch();

    if ($existing) {
        // 取消收藏
        $stmt = $pdo->prepare("DELETE FROM favorites WHERE student_id = ? AND teacher_id = ?");
        $stmt->execute([$_SESSION['user_id'], $teacherId]);
        echo json_encode(['success' => true, 'message' => '已取消关注']);
    } else {
        // 添加收藏
        $stmt = $pdo->prepare("INSERT INTO favorites (student_id, teacher_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $teacherId]);
        echo json_encode(['success' => true, 'message' => '已关注该老师']);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => '操作失败']);
}
?>