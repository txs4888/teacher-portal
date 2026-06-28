<?php
/**
 * 仪表盘图表数据：职称分布 / 院系分布 / 课程周分布
 */
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

// API 简单鉴权
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
  echo json_encode(['success' => false, 'message' => '未登录']);
  exit;
}

try {
  $pdo = getDBConnection();
  if (!$pdo) throw new Exception('数据库连接失败');

  // 1. 职称分布
  $stmt = $pdo->query("SELECT title, COUNT(*) as count FROM teachers WHERE status = 1 GROUP BY title ORDER BY count DESC");
  $titleDist = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // 2. 院系分布 TOP 6
  $stmt = $pdo->query("
    SELECT d.name, COUNT(t.id) as count
    FROM departments d
    LEFT JOIN teachers t ON t.department_id = d.id AND t.status = 1
    GROUP BY d.id, d.name
    ORDER BY count DESC
    LIMIT 6
  ");
  $deptDist = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // 3. 课程周分布
  $stmt = $pdo->query("
    SELECT weekday, COUNT(*) as count
    FROM courses
    WHERE status = 1 AND weekday IS NOT NULL
    GROUP BY weekday
    ORDER BY weekday
  ");
  $weekdayDist = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode([
    'success' => true,
    'titleDist' => array_map(function($x) {
      $x['title'] = $x['title'] ?: '未设置';
      $x['count'] = (int)$x['count'];
      return $x;
    }, $titleDist),
    'deptDist' => array_map(function($x) {
      $x['count'] = (int)$x['count'];
      return $x;
    }, $deptDist),
    'weekdayDist' => array_map(function($x) {
      $x['weekday'] = (int)$x['weekday'];
      $x['count'] = (int)$x['count'];
      return $x;
    }, $weekdayDist)
  ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
  echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
