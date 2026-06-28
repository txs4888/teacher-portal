<?php
/**
 * 公告管理 API（适配现有 announcements 表）
 * GET: 列表/详情
 * POST: 新增/更新/删除/置顶
 */
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

$pdo = getDBConnection();
if (!$pdo) { echo json_encode(['success' => false, 'message' => '数据库连接失败']); exit; }

$method = $_SERVER['REQUEST_METHOD'];

try {
  if ($method === 'GET') {
    $id = $_GET['id'] ?? null;
    if ($id) {
      $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = ?");
      $stmt->execute([$id]);
      $row = $stmt->fetch(PDO::FETCH_ASSOC);
      echo json_encode(['success' => true, 'data' => $row]);
      exit;
    }

    $active = $_GET['active'] ?? null;
    $where = '1=1';
    $params = [];
    if ($active) {
      $where = 'status = 1';
    }
    $stmt = $pdo->query("SELECT * FROM announcements WHERE $where ORDER BY pinned DESC, created_at DESC, id DESC LIMIT 100");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE);
    exit;
  }

  if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $action = $input['action'] ?? 'save';

    if ($action === 'delete') {
      $id = (int)($input['id'] ?? 0);
      $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
      $stmt->execute([$id]);
      echo json_encode(['success' => true, 'message' => '已删除']);
      exit;
    }

    if ($action === 'toggle') {
      $id = (int)($input['id'] ?? 0);
      $stmt = $pdo->prepare("UPDATE announcements SET status = 1 - status WHERE id = ?");
      $stmt->execute([$id]);
      echo json_encode(['success' => true, 'message' => '状态已切换']);
      exit;
    }

    if ($action === 'pin') {
      $id = (int)($input['id'] ?? 0);
      $stmt = $pdo->prepare("UPDATE announcements SET pinned = 1 - pinned WHERE id = ?");
      $stmt->execute([$id]);
      echo json_encode(['success' => true, 'message' => '置顶状态已切换']);
      exit;
    }

    // 新增/更新
    $id = (int)($input['id'] ?? 0);
    $title = trim($input['title'] ?? '');
    $summary = trim($input['summary'] ?? '');
    $content = trim($input['content'] ?? '');
    $category = $input['category'] ?? '通知';
    $organizer = trim($input['organizer'] ?? '');
    $location = trim($input['location'] ?? '');
    $event_date = !empty($input['event_date']) ? $input['event_date'] : null;
    $registration_deadline = !empty($input['registration_deadline']) ? $input['registration_deadline'] : null;
    $max_team_size = isset($input['max_team_size']) ? max(1, (int)$input['max_team_size']) : 5;
    $allow_registration = isset($input['allow_registration']) ? (int)$input['allow_registration'] : 0;
    $pinned = isset($input['pinned']) ? (int)$input['pinned'] : 0;
    $status = isset($input['status']) ? (int)$input['status'] : 1;
    $cover_image = trim($input['cover_image'] ?? '');

    if (!$title || !$content) {
      echo json_encode(['success' => false, 'message' => '标题和内容必填']);
      exit;
    }

    $userId = $_SESSION['user_id'] ?? 1;

    if ($id > 0) {
      $stmt = $pdo->prepare("UPDATE announcements SET title=?, summary=?, content=?, category=?, organizer=?, location=?, event_date=?, registration_deadline=?, max_team_size=?, allow_registration=?, pinned=?, status=?, cover_image=? WHERE id=?");
      $stmt->execute([$title, $summary, $content, $category, $organizer, $location, $event_date, $registration_deadline, $max_team_size, $allow_registration, $pinned, $status, $cover_image, $id]);
      echo json_encode(['success' => true, 'message' => '已更新', 'id' => $id]);
    } else {
      $stmt = $pdo->prepare("INSERT INTO announcements (title, summary, content, category, organizer, location, event_date, registration_deadline, max_team_size, allow_registration, pinned, status, cover_image, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
      $stmt->execute([$title, $summary, $content, $category, $organizer, $location, $event_date, $registration_deadline, $max_team_size, $allow_registration, $pinned, $status, $cover_image, $userId]);
      echo json_encode(['success' => true, 'message' => '已发布', 'id' => $pdo->lastInsertId()]);
    }
    exit;
  }

  echo json_encode(['success' => false, 'message' => '不支持的请求方式']);
} catch (Exception $e) {
  echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
