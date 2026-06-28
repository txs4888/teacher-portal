<?php
/**
 * 教师回复评价
 */
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'teacher'])) {
  echo json_encode(['success' => false, 'message' => '权限不足']);
  exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$id = (int)($input['id'] ?? 0);
$reply = trim($input['reply'] ?? '');

if ($id <= 0 || !$reply) {
  echo json_encode(['success' => false, 'message' => '参数错误']);
  exit;
}

try {
  $pdo = getDBConnection();
  if (!$pdo) throw new Exception('数据库连接失败');

  // 验证评价属于该教师
  if ($_SESSION['role'] === 'teacher') {
    $stmt = $pdo->prepare("SELECT r.id FROM teacher_reviews r JOIN teachers t ON r.teacher_id = t.id WHERE r.id = ? AND t.user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    if (!$stmt->fetch()) {
      echo json_encode(['success' => false, 'message' => '无权操作此评价']);
      exit;
    }
  }

  $stmt = $pdo->prepare("UPDATE teacher_reviews SET reply = ?, replied_at = NOW() WHERE id = ?");
  $stmt->execute([$reply, $id]);

  echo json_encode(['success' => true, 'message' => '回复成功']);
} catch (Exception $e) {
  echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
