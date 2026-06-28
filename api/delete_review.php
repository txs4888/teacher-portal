<?php
/**
 * 学生删除自己的评价
 */
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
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

  // 验证评价属于当前学生（允许删除任何状态，包括已回复的）
  $stmt = $pdo->prepare("SELECT id, student_id FROM teacher_reviews WHERE id = ?");
  $stmt->execute([$id]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$row) {
    echo json_encode(['success' => false, 'message' => '评价不存在']);
    exit;
  }
  if ((int)$row['student_id'] !== (int)$_SESSION['user_id']) {
    echo json_encode(['success' => false, 'message' => '无权操作此评价']);
    exit;
  }
  // 允许删除已回复的评价（学生有权移除自己的所有评价）

  // 软删除：标记 status=0（实际也可直接 DELETE，但保留历史记录更好）
  $stmt = $pdo->prepare("UPDATE teacher_reviews SET status = 0 WHERE id = ? AND student_id = ?");
  $stmt->execute([$id, $_SESSION['user_id']]);

  if ($stmt->rowCount() > 0) {
    echo json_encode(['success' => true, 'message' => '评价已删除']);
  } else {
    echo json_encode(['success' => false, 'message' => '删除失败']);
  }
} catch (Exception $e) {
  echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}