<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->query("SELECT id, name FROM departments ORDER BY sort_order, name");
echo json_encode($stmt->fetchAll());
?>