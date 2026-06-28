<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$id = isset($_POST['id']) && !empty($_POST['id']) ? intval($_POST['id']) : null;
$name = trim($_POST['name'] ?? '');
$title = trim($_POST['title'] ?? '');
$position = trim($_POST['position'] ?? '');
$departmentId = $_POST['department_id'] ?? null;
$education = trim($_POST['education'] ?? '');
$email = trim($_POST['email'] ?? '');
$officeLocation = trim($_POST['office_location'] ?? '');
$officePhone = trim($_POST['office_phone'] ?? '');
$researchArea = trim($_POST['research_area'] ?? '');
$introduction = trim($_POST['introduction'] ?? '');

if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Name is required']);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);

try {
    if ($id) {
        $stmt = $pdo->prepare("UPDATE teachers SET name=?, title=?, position=?, department_id=?, education=?, email=?, office_location=?, office_phone=?, research_area=?, introduction=?, updated_at=NOW() WHERE id=?");
        $stmt->execute([$name, $title, $position, $departmentId ?: null, $education, $email, $officeLocation, $officePhone, $researchArea, $introduction, $id]);
        $log = $pdo->prepare("INSERT INTO operation_logs (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent) VALUES (?, ?, ?, ?, 'update', 'teacher', ?, ?, ?, ?, ?)");
        $log->execute([$_SESSION['user_id'], $_SESSION['username'], $_SESSION['real_name'], $_SESSION['role'], $id, $name, '更新教师: ' . $name, $ip, $ua]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO teachers (name, title, position, department_id, education, email, office_location, office_phone, research_area, introduction) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $title, $position, $departmentId ?: null, $education, $email, $officeLocation, $officePhone, $researchArea, $introduction]);
        $newId = $pdo->lastInsertId();
        $log = $pdo->prepare("INSERT INTO operation_logs (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent) VALUES (?, ?, ?, ?, 'create', 'teacher', ?, ?, ?, ?, ?)");
        $log->execute([$_SESSION['user_id'], $_SESSION['username'], $_SESSION['real_name'], $_SESSION['role'], $newId, $name, '新增教师: ' . $name, $ip, $ua]);
    }
    echo json_encode(['success' => true, 'message' => 'Saved successfully']);
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Failed to save']);
}
?>