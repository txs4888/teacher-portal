<?php
/**
 * 全局搜索 API
 * GET ?q=keyword
 * 返回教师和课程的简略信息
 */
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');
if (mb_strlen($q) < 1) {
  echo json_encode(['success' => true, 'teachers' => [], 'courses' => []]);
  exit;
}

try {
  $pdo = getDBConnection();
  if (!$pdo) throw new Exception('数据库连接失败');
  $kw = '%' . $q . '%';

  // 搜索教师（按姓名/研究方向）
  $stmt = $pdo->prepare("
    SELECT t.id, t.name, t.title, d.name as department_name, t.photo
    FROM teachers t
    LEFT JOIN departments d ON t.department_id = d.id
    WHERE t.status = 1 AND (t.name LIKE ? OR t.research_area LIKE ?)
    ORDER BY t.id ASC
    LIMIT 8
  ");
  $stmt->execute([$kw, $kw]);
  $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // 搜索课程（按名称/代码）
  $stmt = $pdo->prepare("
    SELECT c.id, c.name, c.code, t.name as teacher_name
    FROM courses c
    LEFT JOIN teachers t ON c.teacher_id = t.id
    WHERE c.status = 1 AND (c.name LIKE ? OR c.code LIKE ?)
    ORDER BY c.id ASC
    LIMIT 8
  ");
  $stmt->execute([$kw, $kw]);
  $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

  echo json_encode([
    'success' => true,
    'teachers' => $teachers,
    'courses' => $courses
  ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
  echo json_encode(['success' => false, 'message' => $e->getMessage(), 'teachers' => [], 'courses' => []]);
}
