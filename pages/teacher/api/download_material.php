<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT file_path, file_name FROM course_materials WHERE id = ? AND status = 1");
$stmt->execute([$id]);
$file = $stmt->fetch();

if (!$file) {
    echo json_encode(['success' => false, 'message' => '文件不存在']);
    exit;
}

// 更新下载次数
$pdo->prepare("UPDATE course_materials SET download_count = download_count + 1 WHERE id = ?")->execute([$id]);

$fullPath = dirname(__FILE__) . '/../../../' . $file['file_path'];
if (file_exists($fullPath)) {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . rawurlencode($file['file_name']) . '"');
    readfile($fullPath);
    exit;
} else {
    echo json_encode(['success' => false, 'message' => '文件未找到']);
}
?>