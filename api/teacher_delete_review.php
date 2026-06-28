<?php
/**
 * 教师删除收到的学生评价（软删）
 * 验证：必须是该教师的评价，且当前用户是教师
 */
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'teacher') {
  echo json_encode(['success' => false, 'message' => '权限不足']);
  exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$id = (int)($input['id'] ?? 0);

if ($id <= 0) {
  echo json_encode(['success' => false, 'message' => '参数错误']);
  exit;
}

try {
  $pdo = getDBConnection();
  if (!$pdo) throw new Exception('数据库连接失败');

  // 验证评价属于当前教师
  $stmt = $pdo->prepare("
    SELECT r.id, r.teacher_id
    FROM teacher_reviews r
    JOIN teachers t ON r.teacher_id = t.id
    WHERE r.id = ? AND t.user_id = ?
  ");
  $stmt->execute([$id, $_SESSION['user_id']]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$row) {
    echo json_encode(['success' => false, 'message' => '评价不存在或无权操作']);
    exit;
  }

  // 软删除
  $stmt = $pdo->prepare("UPDATE teacher_reviews SET status = 0 WHERE id = ?");
  $stmt->execute([$id]);

  if ($stmt->rowCount() > 0) {
    echo json_encode(['success' => true, 'message' => '评价已删除']);
  } else {
    echo json_encode(['success' => false, 'message' => '删除失败']);
  }
} catch (Exception $e) {
  echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}