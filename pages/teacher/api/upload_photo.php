<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$teacherId = $_POST['teacher_id'] ?? '';

if (empty($teacherId)) {
    echo json_encode(['success' => false, 'message' => 'Invalid teacher ID']);
    exit;
}

// Verify the teacher belongs to the current user
$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM teachers WHERE id = ? AND user_id = ?");
$stmt->execute([$teacherId, $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Handle file upload
if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    $errorMsg = 'No file uploaded';
    if (isset($_FILES['photo'])) {
        switch ($_FILES['photo']['error']) {
            case UPLOAD_ERR_INI_SIZE: $errorMsg = 'File too large'; break;
            case UPLOAD_ERR_FORM_SIZE: $errorMsg = 'File too large'; break;
            case UPLOAD_ERR_PARTIAL: $errorMsg = 'Upload incomplete'; break;
            case UPLOAD_ERR_NO_FILE: $errorMsg = 'No file selected'; break;
            default: $errorMsg = 'Upload error';
        }
    }
    echo json_encode(['success' => false, 'message' => $errorMsg]);
    exit;
}

// Validate file type
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $_FILES['photo']['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedTypes)) {
    echo json_encode(['success' => false, 'message' => 'Only JPG/PNG/GIF/WebP allowed']);
    exit;
}

// Max file size 2MB
if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
    echo json_encode(['success' => false, 'message' => 'Max 2MB allowed']);
    exit;
}

// Correct path: from pages/teacher/api/ up 3 levels to project root
$uploadBase = dirname(dirname(dirname(__DIR__))) . '/uploads/teachers';
if (!is_dir($uploadBase)) {
    mkdir($uploadBase, 0755, true);
}

$ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
$newName = 'teacher_' . $teacherId . '_' . time() . '.' . $ext;
$targetPath = $uploadBase . '/' . $newName;

if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
    // Update database with relative path
    $photoPath = 'teachers/' . $newName;
    $stmt = $pdo->prepare("UPDATE teachers SET photo = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$photoPath, $teacherId]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Upload successful',
        'photo' => $photoPath
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save file']);
}
?>