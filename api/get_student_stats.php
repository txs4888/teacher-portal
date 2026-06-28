<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['totalTeachers' => 0, 'myFavorites' => 0, 'totalCourses' => 0]);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['totalTeachers' => 0, 'myFavorites' => 0, 'totalCourses' => 0]);
    exit;
}

try {
    $totalTeachers = (int)$pdo->query("SELECT COUNT(*) FROM teachers WHERE status=1")->fetchColumn();
    $totalCourses = (int)$pdo->query("SELECT COUNT(*) FROM courses WHERE status=1")->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM favorites WHERE student_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $myFavorites = (int)$stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM teacher_reviews WHERE student_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $myReviews = (int)$stmt->fetchColumn();

    echo json_encode([
        'success' => true,
        'totalTeachers' => $totalTeachers,
        'myFavorites' => $myFavorites,
        'totalCourses' => $totalCourses,
        'myReviews' => $myReviews
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'totalTeachers' => 0, 'myFavorites' => 0, 'totalCourses' => 0, 'myReviews' => 0, 'message' => $e->getMessage()]);
}
?>
