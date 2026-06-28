<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$id = $_POST['id'] ?? '';
$title = trim($_POST['title'] ?? '');
$position = trim($_POST['position'] ?? '');
$education = trim($_POST['education'] ?? '');
$email = trim($_POST['email'] ?? '');
$officeLocation = trim($_POST['office_location'] ?? '');
$officePhone = trim($_POST['office_phone'] ?? '');
$researchArea = trim($_POST['research_area'] ?? '');
$introduction = trim($_POST['introduction'] ?? '');

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE teachers SET title=?, position=?, education=?, email=?, office_location=?, office_phone=?, research_area=?, introduction=?, updated_at=NOW() WHERE id=?");
    $stmt->execute([$title, $position, $education, $email, $officeLocation, $officePhone, $researchArea, $introduction, $id]);
    echo json_encode(['success' => true, 'message' => 'Saved successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to save']);
}
?>