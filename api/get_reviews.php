<?php
/**
 * 获取某教师的评价列表（公开）
 */
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

$teacherId = isset($_GET['teacher_id']) ? (int)$_GET['teacher_id'] : 0;
if ($teacherId <= 0) {
  echo json_encode(['success' => false, 'data' => [], 'message' => '参数错误']);
  exit;
}

try {
  $pdo = getDBConnection();
  if (!$pdo) throw new Exception('数据库连接失败');

  $stmt = $pdo->prepare("
    SELECT r.id, r.rating, r.content, r.reply, r.replied_at, r.created_at,
           u.real_name as student_name
    FROM teacher_reviews r
    JOIN users u ON r.student_id = u.id
    WHERE r.teacher_id = ? AND r.status = 1
    ORDER BY r.created_at DESC
    LIMIT 50
  ");
  $stmt->execute([$teacherId]);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode(['success' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
  echo json_encode(['success' => false, 'data' => [], 'message' => $e->getMessage()]);
}
