<?php
require_once __DIR__ . '/../config.php';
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

try {
    $stmt = $pdo->prepare("
        SELECT t.*, d.name as department_name, f.id as favorite_id, DATE_FORMAT(f.created_at, '%Y-%m-%d') as created_at
        FROM favorites f
        JOIN teachers t ON f.teacher_id = t.id
        LEFT JOIN departments d ON t.department_id = d.id
        WHERE f.student_id = ?
        ORDER BY f.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    echo json_encode($stmt->fetchAll());
} catch (Exception $e) {
    echo json_encode([]);
}
?>
