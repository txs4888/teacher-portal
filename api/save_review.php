<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit;
}

$userId = $_SESSION['user_id'];
$role = $_SESSION['role'];

$teacherId = isset($_POST['teacher_id']) ? intval($_POST['teacher_id']) : 0;
$rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
$content = trim($_POST['content'] ?? '');
$reply = trim($_POST['reply'] ?? '');

if ($role === 'student') {
    // 学生提交评价
    if (!$teacherId || !$rating || $rating < 1 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => '请提供完整的评价信息']);
        exit;
    }
    if (!$content) {
        echo json_encode(['success' => false, 'message' => '请填写评价内容']);
        exit;
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => '数据库错误']);
        exit;
    }
    
    try {
        // 检查是否已评价
        $check = $pdo->prepare("SELECT id FROM teacher_reviews WHERE teacher_id = ? AND student_id = ?");
        $check->execute([$teacherId, $userId]);
        $existing = $check->fetch();
        
        if ($existing) {
            // 更新评价
            $stmt = $pdo->prepare("UPDATE teacher_reviews SET rating = ?, content = ?, reply = NULL, replied_at = NULL WHERE id = ?");
            $stmt->execute([$rating, $content, $existing['id']]);
            echo json_encode(['success' => true, 'message' => '评价已更新']);
        } else {
            // 新增评价
            $stmt = $pdo->prepare("INSERT INTO teacher_reviews (teacher_id, student_id, rating, content) VALUES (?, ?, ?, ?)");
            $stmt->execute([$teacherId, $userId, $rating, $content]);
            echo json_encode(['success' => true, 'message' => '评价提交成功']);
        }
    } catch (Exception $e) {
        error_log($e->getMessage());
        echo json_encode(['success' => false, 'message' => '操作失败']);
    }
    
} elseif ($role === 'teacher') {
    // 教师回复评价
    $reviewId = isset($_POST['review_id']) ? intval($_POST['review_id']) : 0;
    if (!$reviewId || !$reply) {
        echo json_encode(['success' => false, 'message' => '请填写回复内容']);
        exit;
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        echo json_encode(['success' => false, 'message' => '数据库错误']);
        exit;
    }
    
    try {
        // 检查是否是该教师的评价
        $check = $pdo->prepare("SELECT id FROM teacher_reviews WHERE id = ? AND teacher_id = ?");
        $check->execute([$reviewId, $_SESSION['teacher_id'] ?? 0]);
        if (!$check->fetch()) {
            echo json_encode(['success' => false, 'message' => '无权回复此评价']);
            exit;
        }
        
        $stmt = $pdo->prepare("UPDATE teacher_reviews SET reply = ?, replied_at = NOW() WHERE id = ?");
        $stmt->execute([$reply, $reviewId]);
        echo json_encode(['success' => true, 'message' => '回复成功']);
    } catch (Exception $e) {
        error_log($e->getMessage());
        echo json_encode(['success' => false, 'message' => '操作失败']);
    }
} else {
    echo json_encode(['success' => false, 'message' => '无权操作']);
}
?>