<?php
/**
 * 关注度 TOP 教师
 */
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
  echo json_encode(['success' => false, 'data' => [], 'message' => '未登录']);
  exit;
}

$limit = isset($_GET['limit']) ? max(1, min(20, (int)$_GET['limit'])) : 5;

try {
  $pdo = getDBConnection();
  if (!$pdo) throw new Exception('数据库连接失败');
  $stmt = $pdo->prepare("
    SELECT t.id, t.name, t.title, d.name as department_name,
           (SELECT COUNT(*) FROM favorites f WHERE f.teacher_id = t.id) as fav_count
    FROM teachers t
    LEFT JOIN departments d ON t.department_id = d.id
    WHERE t.status = 1
    ORDER BY fav_count DESC, t.id ASC
    LIMIT :limit
  ");
  $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
  $stmt->execute();
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode(['success' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
  echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
