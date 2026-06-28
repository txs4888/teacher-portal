<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    echo json_encode(['success' => false, 'message' => '未授权']);
    exit;
}

$courseId = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

if (!$courseId || !$title) {
    echo json_encode(['success' => false, 'message' => '请填写完整信息']);
    exit;
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => '请选择要上传的文件']);
    exit;
}

$file = $_FILES['file'];
$maxSize = 50 * 1024 * 1024; // 50MB

if ($file['size'] > $maxSize) {
    echo json_encode(['success' => false, 'message' => '文件大小不能超过50MB']);
    exit;
}

// 获取教师ID
$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT id FROM teachers WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$teacher = $stmt->fetch();
if (!$teacher) {
    echo json_encode(['success' => false, 'message' => '教师信息不存在']);
    exit;
}
$teacherId = $teacher['id'];

// 创建上传目录
$uploadDir = '../../../uploads/materials/';
if (!is_dir(dirname(__FILE__) . '/' . $uploadDir)) {
    mkdir(dirname(__FILE__) . '/' . $uploadDir, 0755, true);
}

// 生成唯一文件名
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$newName = uniqid('mat_') . '.' . $ext;
$destPath = $uploadDir . $newName;

if (!move_uploaded_file($file['tmp_name'], dirname(__FILE__) . '/' . $destPath)) {
    echo json_encode(['success' => false, 'message' => '文件上传失败']);
    exit;
}

// 保存记录
$stmt = $pdo->prepare("
    INSERT INTO course_materials (course_id, teacher_id, title, file_path, file_name, file_type, file_size, description)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([
    $courseId,
    $teacherId,
    $title,
    $destPath,
    $file['name'],
    $ext,
    $file['size'],
    $description
]);

echo json_encode(['success' => true, 'message' => '上传成功']);
?>