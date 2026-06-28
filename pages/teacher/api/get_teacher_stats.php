<?php
require_once '../../../config.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['totalCourses' => 0, 'totalStudents' => 0, 'totalCapacity' => 0]);
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    echo json_encode(['totalCourses' => 0, 'totalStudents' => 0, 'totalCapacity' => 0]);
    exit;
}

try {
    // 查找当前用户的教师记录
    $stmt = $pdo->prepare("SELECT id FROM teachers WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $teacher = $stmt->fetch();

    if (!$teacher) {
        echo json_encode(['totalCourses' => 0, 'totalStudents' => 0, 'totalCapacity' => 0]);
        exit;
    }

    $teacherId = $teacher['id'];

    $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM courses WHERE teacher_id = ? AND status = 1");
    $stmt->execute([$teacherId]);
    $totalCourses = $stmt->fetch()['cnt'];

    $stmt = $pdo->prepare("SELECT COUNT(DISTINCT student_id) as cnt FROM favorites WHERE teacher_id = ?");
    $stmt->execute([$teacherId]);
    $totalStudents = $stmt->fetch()['cnt'];

    $stmt = $pdo->prepare("SELECT SUM(capacity) as total FROM courses WHERE teacher_id = ? AND status = 1");
    $stmt->execute([$teacherId]);
    $totalCapacity = $stmt->fetch()['total'] ?? 0;

    // 评价统计
    $stmt = $pdo->prepare("SELECT COUNT(*) as cnt, AVG(rating) as avg_rating FROM teacher_reviews WHERE teacher_id = ? AND status = 1");
    $stmt->execute([$teacherId]);
    $reviewStat = $stmt->fetch();
    $totalReviews = (int)($reviewStat['cnt'] ?? 0);
    $avgRating = round((float)($reviewStat['avg_rating'] ?? 0), 1);

    echo json_encode([
        'success' => true,
        'totalCourses' => (int)$totalCourses,
        'totalStudents' => (int)$totalStudents,
        'totalCapacity' => (int)$totalCapacity,
        'totalReviews' => $totalReviews,
        'avgRating' => $avgRating
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'totalCourses' => 0, 'totalStudents' => 0, 'totalCapacity' => 0, 'totalReviews' => 0, 'avgRating' => 0, 'message' => $e->getMessage()]);
}
?>