<?php
/**
 * 教师获取收到的学生评价（按 teacher_id 查）
 */
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
  echo json_encode(['success' => false, 'message' => '权限不足', 'data' => []]);
  exit;
}

try {
  $pdo = getDBConnection();
  if (!$pdo) throw new Exception('数据库连接失败');

  // 先查 teacher.id
  $stmt = $pdo->prepare("SELECT id FROM teachers WHERE user_id = ?");
  $stmt->execute([$_SESSION['user_id']]);
  $teacher = $stmt->fetch();
  if (!$teacher) {
    echo json_encode(['success' => true, 'data' => [], 'stats' => ['total' => 0, 'avg' => '0.0']]);
    exit;
  }
  $teacherId = (int)$teacher['id'];

  // 查该教师收到的所有评价
  $limit = isset($_GET['limit']) ? max(1, min(200, (int)$_GET['limit'])) : 100;
  $stmt = $pdo->prepare("
    SELECT r.id, r.teacher_id, r.student_id, r.rating, r.content, r.reply, r.replied_at, r.status, r.created_at,
           u.real_name as student_name, u.username as student_username
    FROM teacher_reviews r
    JOIN users u ON r.student_id = u.id
    WHERE r.teacher_id = ? AND r.status = 1
    ORDER BY r.created_at DESC
    LIMIT $limit
  ");
  $stmt->execute([$teacherId]);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // 统计
  $total = count($rows);
  $sum = 0;
  $repliedCount = 0;
  $dist = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
  foreach ($rows as $r) {
    $sum += (int)$r['rating'];
    if (!empty($r['reply'])) $repliedCount++;
    $rating = (int)$r['rating'];
    if (isset($dist[$rating])) $dist[$rating]++;
  }
  $avg = $total > 0 ? round($sum / $total, 1) : 0;

  echo json_encode([
    'success' => true,
    'data' => $rows,
    'stats' => [
      'total' => $total,
      'avg' => (string)$avg,
      'replied' => $repliedCount,
      'pending' => $total - $repliedCount,
      'distribution' => $dist,
    ]
  ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
  echo json_encode(['success' => false, 'message' => $e->getMessage(), 'data' => []]);
}