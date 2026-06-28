<?php
/**
 * 登录处理 - 同时支持 AJAX 和普通表单提交
 */
require_once '../../config.php';

// 检测是否 AJAX 请求
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
        || (!empty($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // GET 请求 - 直接跳转回登录页
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        header('Location: ../../index.html?error=invalid_request');
        exit;
    }
    $msg = '请求方式错误';
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => $msg]);
    } else {
        $_SESSION['login_error'] = $msg;
        header('Location: ../../index.html?error=invalid_request');
    }
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$role = trim($_POST['role'] ?? '');

if (empty($username) || empty($password) || empty($role)) {
    $msg = '请填写完整信息';
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => $msg]);
    } else {
        $_SESSION['login_error'] = $msg;
        header('Location: ../../index.html?error=incomplete');
    }
    exit;
}

$validRoles = ['admin', 'teacher', 'student'];
if (!in_array($role, $validRoles)) {
    $msg = '无效的身份选择';
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => $msg]);
    } else {
        $_SESSION['login_error'] = $msg;
        header('Location: ../../index.html?error=invalid_role');
    }
    exit;
}

$pdo = getDBConnection();
if (!$pdo) {
    $msg = '数据库连接失败';
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => $msg]);
    } else {
        $_SESSION['login_error'] = $msg;
        header('Location: ../../index.html?error=db_failed');
    }
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, username, password, real_name, role, status FROM users WHERE username = ? AND role = ? AND status = 1");
    $stmt->execute([$username, $role]);
    $user = $stmt->fetch();

    if (!$user) {
        $msg = '用户不存在或已被禁用';
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => $msg]);
        } else {
            $_SESSION['login_error'] = $msg;
            header('Location: ../../index.html?error=user_not_found');
        }
        exit;
    }

    if (!password_verify($password, $user['password'])) {
        $msg = '密码错误';
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => $msg]);
        } else {
            $_SESSION['login_error'] = $msg;
            header('Location: ../../index.html?error=wrong_password');
        }
        exit;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['real_name'] = $user['real_name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['login_time'] = time();

    // PHP header() 相对 login.php 位置；JS location.href 相对 index.html 位置
    $phpRedirects = [
        'admin' => '../admin/dashboard.php',
        'teacher' => '../teacher/dashboard.php',
        'student' => '../student/dashboard.php'
    ];
    $jsRedirects = [
        'admin' => 'pages/admin/dashboard.php',
        'teacher' => 'pages/teacher/dashboard.php',
        'student' => 'pages/student/dashboard.php'
    ];

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => true,
            'message' => '登录成功',
            'redirect' => $jsRedirects[$role]
        ]);
    } else {
        header('Location: ' . $phpRedirects[$role]);
    }

} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    $msg = '系统错误';
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => $msg]);
    } else {
        $_SESSION['login_error'] = $msg;
        header('Location: ../../index.html?error=system_error');
    }
}
?>