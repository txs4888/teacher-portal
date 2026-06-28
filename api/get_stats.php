<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['error' => 'Database error', 'message' => '鏁版嵁搴撹繛鎺ュけ璐ワ紝璇锋鏌?config.php 涓殑 DB_USER/DB_PASS', 'db_error' => $GLOBALS['DB_LAST_ERROR'] ?? '']);
    exit;
}

try {
    $teachers = (int)$pdo->query("SELECT COUNT(*) FROM teachers WHERE status=1")->fetchColumn();
    $courses = (int)$pdo->query("SELECT COUNT(*) FROM courses WHERE status=1")->fetchColumn();
    $departments = (int)$pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();
    $students = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='student' AND status=1")->fetchColumn();
    $favorites = (int)$pdo->query("SELECT COUNT(*) FROM favorites")->fetchColumn();
    $reviews = (int)$pdo->query("SELECT COUNT(*) FROM teacher_reviews WHERE status=1")->fetchColumn();
    $announcements = (int)$pdo->query("SELECT COUNT(*) FROM announcements WHERE status=1")->fetchColumn();

    echo json_encode([
        'success' => true,
        'totalTeachers' => $teachers,
        'totalCourses' => $courses,
        'totalDepartments' => $departments,
        'totalStudents' => $students,
        'totalFavorites' => $favorites,
        'totalReviews' => $reviews,
        'totalAnnouncements' => $announcements
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'totalTeachers' => 0, 'totalCourses' => 0, 'totalDepartments' => 0, 'totalStudents' => 0, 'totalFavorites' => 0, 'totalReviews' => 0, 'totalAnnouncements' => 0, 'message' => $e->getMessage()]);
}
?>
