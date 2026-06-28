<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$id = isset($_POST['id']) && !empty($_POST['id']) ? intval($_POST['id']) : null;
$name = trim($_POST['name'] ?? '');
$code = trim($_POST['code'] ?? '');
$teacherId = $_POST['teacher_id'] ?? null;
$credit = $_POST['credit'] ?? null;
$semester = trim($_POST['semester'] ?? '');
$capacity = $_POST['capacity'] ?? null;
$weekday = $_POST['weekday'] ?? null;
$location = trim($_POST['location'] ?? '');
$startSection = $_POST['start_section'] ?? null;
$endSection = $_POST['end_section'] ?? null;
$description = trim($_POST['description'] ?? '');

if (empty($name) || empty($teacherId)) {
    echo json_encode(['success' => false, 'message' => '课程名称和授课教师不能为空']);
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
        $stmt = $pdo->prepare("UPDATE courses SET name=?, code=?, teacher_id=?, credit=?, semester=?, capacity=?, weekday=?, start_section=?, end_section=?, location=?, description=? WHERE id=?");
        $stmt->execute([$name, $code, $teacherId, $credit, $semester, $capacity, $weekday, $startSection, $endSection, $location, $description, $id]);
        $log = $pdo->prepare("INSERT INTO operation_logs (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent) VALUES (?, ?, ?, ?, 'update', 'course', ?, ?, ?, ?, ?)");
        $log->execute([$_SESSION['user_id'], $_SESSION['username'], $_SESSION['real_name'], $_SESSION['role'], $id, $name, '更新课程: ' . $name, $ip, $ua]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO courses (name, code, teacher_id, credit, semester, capacity, weekday, start_section, end_section, location, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $code, $teacherId, $credit, $semester, $capacity, $weekday, $startSection, $endSection, $location, $description]);
        $newId = $pdo->lastInsertId();
        $log = $pdo->prepare("INSERT INTO operation_logs (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent) VALUES (?, ?, ?, ?, 'create', 'course', ?, ?, ?, ?, ?)");
        $log->execute([$_SESSION['user_id'], $_SESSION['username'], $_SESSION['real_name'], $_SESSION['role'], $newId, $name, '新增课程: ' . $name, $ip, $ua]);
    }
    echo json_encode(['success' => true, 'message' => '保存成功']);
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => '保存失败']);
}
?>