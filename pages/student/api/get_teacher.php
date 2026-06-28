<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['error' => 'Database error']);
    exit;
}

$stmt = $pdo->prepare("SELECT t.*, d.name as department_name FROM teachers t LEFT JOIN departments d ON t.department_id = d.id WHERE t.id = ?");
$stmt->execute([$id]);
$teacher = $stmt->fetch();

if ($teacher) {
    // 检查是否被当前用户收藏
    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT id FROM favorites WHERE student_id = ? AND teacher_id = ?");
        $stmt->execute([$_SESSION['user_id'], $id]);
        $teacher['is_favorited'] = $stmt->fetch() ? true : false;
    } else {
        $teacher['is_favorited'] = false;
    }
    echo json_encode($teacher);
} else {
    echo json_encode(['error' => 'Teacher not found']);
}
?>