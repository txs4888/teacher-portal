<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode([]);
    exit;
}

$semester = $_GET['semester'] ?? '';

$sql = "SELECT c.*, t.name as teacher_name, t.title as teacher_title
        FROM courses c
        LEFT JOIN teachers t ON c.teacher_id = t.id
        WHERE c.status = 1";
$params = [];

if ($semester) {
    $sql .= " AND c.semester = ?";
    $params[] = $semester;
}

$sql .= " ORDER BY c.weekday ASC, c.start_section ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
echo json_encode($stmt->fetchAll());
?>