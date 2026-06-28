<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

$courseId = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['error' => 'Database error']);
    exit;
}

$sql = "SELECT m.*, c.name as course_name, t.name as teacher_name
        FROM course_materials m
        LEFT JOIN courses c ON m.course_id = c.id
        LEFT JOIN teachers t ON m.teacher_id = t.id
        WHERE m.course_id = ? AND m.status = 1
        ORDER BY m.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$courseId]);
$materials = $stmt->fetchAll();

echo json_encode($materials);
?>