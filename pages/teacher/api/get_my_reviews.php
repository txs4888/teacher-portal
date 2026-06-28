<?php
/**
 * 教师获取收到的评价
 */
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
  echo json_encode(['success' => false, 'message' => '未登录']);
  exit;
}

$userId = $_SESSION['user_id'];
$limit = isset($_GET['limit']) ? max(1, min(50, (int)$_GET['limit'])) : 10;

try {
  $pdo = getDBConnection();
  if (!$pdo) throw new Exception('数据库连接失败');

  $stmt = $pdo->prepare("
    SELECT r.id, r.rating, r.content, r.reply, r.replied_at, r.created_at,
           u.real_name as student_name
    FROM teacher_reviews r
    JOIN users u ON r.student_id = u.id
    JOIN teachers t ON r.teacher_id = t.id
    WHERE t.user_id = ? AND r.status = 1
    ORDER BY r.created_at DESC
    LIMIT $limit
  ");
  $stmt->execute([$userId]);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // 统计
  $stmt2 = $pdo->prepare("
    SELECT COUNT(*) as cnt, AVG(rating) as avg_rating
    FROM teacher_reviews r
    JOIN teachers t ON r.teacher_id = t.id
    WHERE t.user_id = ? AND r.status = 1
  ");
  $stmt2->execute([$userId]);
  $stat = $stmt2->fetch(PDO::FETCH_ASSOC);

  echo json_encode([
    'success' => true,
    'data' => $rows,
    'total' => (int)($stat['cnt'] ?? 0),
    'avg_rating' => round((float)($stat['avg_rating'] ?? 0), 1)
  ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
  echo json_encode(['success' => false, 'message' => $e->getMessage(), 'data' => []]);
}
