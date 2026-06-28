<?php
/**
 * 权限验证
 */
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header('Location: ../../index.html');
    exit;
}

if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > SESSION_TIMEOUT) {
    session_destroy();
    header('Location: ../../index.html?expired=1');
    exit;
}

$_SESSION['login_time'] = time();

// 角色可访问的页面
$rolePages = [
    'admin' => ['dashboard.php', 'teachers.php', 'courses.php', 'departments.php', 'users.php', 'announcements.php', 'logs.php', 'campus_map.php'],
    'teacher' => ['dashboard.php', 'profile.php', 'my-courses.php', 'students.php', 'reviews.php', 'campus_map.php'],
    'student' => ['dashboard.php', 'teachers.php', 'search.php', 'favorites.php', 'schedule.php', 'my-reviews.php', 'campus_map.php']
];

$currentPage = basename($_SERVER['PHP_SELF']);
$allowed = false;

foreach ($rolePages as $role => $pages) {
    if ($_SESSION['role'] === $role && in_array($currentPage, $pages)) {
        $allowed = true;
        break;
    }
}

if (!$allowed) {
    $redirects = [
        'admin' => 'dashboard.php',
        'teacher' => 'dashboard.php',
        'student' => 'dashboard.php'
    ];
    header('Location: ' . $redirects[$_SESSION['role']]);
    exit;
}

/**
 * API 鉴权 - JSON 错误返回
 */
function require_login_api() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => '未登录', 'redirect' => '../../index.html']);
        exit;
    }
}

function require_admin_api() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => '未登录', 'redirect' => '../../index.html']);
        exit;
    }
    if ($_SESSION['role'] !== 'admin') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => '权限不足']);
        exit;
    }
}

function require_teacher_api() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => '未登录', 'redirect' => '../../index.html']);
        exit;
    }
    if (!in_array($_SESSION['role'], ['admin', 'teacher'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => '权限不足']);
        exit;
    }
}
?>