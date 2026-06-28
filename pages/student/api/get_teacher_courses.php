<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

$teacherId = isset($_GET['teacher_id']) ? intval($_GET['teacher_id']) : 0;

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode([]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT c.*, t.name as teacher_name
        FROM courses c
        JOIN teachers t ON c.teacher_id = t.id
        WHERE c.teacher_id = ? AND c.status = 1
        ORDER BY c.weekday, c.start_section
    ");
    $stmt->execute([$teacherId]);
    echo json_encode($stmt->fetchAll());
} catch (Exception $e) {
    echo json_encode([]);
}
?>