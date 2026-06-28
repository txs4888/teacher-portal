<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    echo json_encode(['success' => false, 'message' => '未授权']);
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    echo json_encode(['success' => false, 'message' => '参数错误']);
    exit;
}

$pdo = getDBConnection();

// 获取教师ID
$stmt = $pdo->prepare("SELECT id FROM teachers WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$teacher = $stmt->fetch();
if (!$teacher) {
    echo json_encode(['success' => false, 'message' => '教师信息不存在']);
    exit;
}

// 检查是否是本人的资料
$stmt = $pdo->prepare("SELECT id FROM course_materials WHERE id = ? AND teacher_id = ?");
$stmt->execute([$id, $teacher['id']]);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => '无权删除此资料']);
    exit;
}

// 软删除
$stmt = $pdo->prepare("UPDATE course_materials SET status = 0 WHERE id = ?");
$stmt->execute([$id]);

echo json_encode(['success' => true, 'message' => '删除成功']);
?>