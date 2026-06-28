<?php
/**
 * 学生获取自己的评价
 */
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'data' => []]);
  exit;
}

try {
  $pdo = getDBConnection();
  if (!$pdo) throw new Exception('数据库连接失败');

  $stmt = $pdo->prepare("
    SELECT r.id, r.teacher_id, r.rating, r.content, r.reply, r.replied_at, r.created_at,
           t.name as teacher_name, t.title as teacher_title, t.photo as teacher_photo, d.name as teacher_dept
    FROM teacher_reviews r
    JOIN teachers t ON r.teacher_id = t.id
    LEFT JOIN departments d ON t.department_id = d.id
    WHERE r.student_id = ?
    ORDER BY r.created_at DESC
  ");
  $stmt->execute([$_SESSION['user_id']]);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode(['success' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
  echo json_encode(['success' => false, 'data' => [], 'message' => $e->getMessage()]);
}
