<?php
/**
 * 用户注册 - 同时支持 AJAX 和普通表单提交
 *
 * 安全策略：
 *   - 不允许注册 admin 角色（只能由管理员后台创建）
 *   - 学生注册：status=1，立即激活
 *   - 教师注册：status=0，需管理员审核通过
 *   - 密码使用 bcrypt (password_hash) 加密存储
 */
require_once '../../config.php';

// 检测是否 AJAX 请求
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
        || (!empty($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

/**
 * 统一响应输出
 */
function respond($isAjax, $success, $message, $redirect = null, $code = null) {
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        $payload = ['success' => $success, 'message' => $message];
        if ($redirect) $payload['redirect'] = $redirect;
        if ($code) $payload['code'] = $code;
        echo json_encode($payload);
    } else {
        if ($success) {
            // 表单提交成功：跳转到登录页并附带状态参数
            $sep = (strpos('index.html', '?') !== false) ? '&' : '?';
            header('Location: ../../index.html' . $sep . 'registered=1&role=' . urlencode($_POST['role'] ?? ''));
        } else {
            $_SESSION['register_error'] = $message;
            $errorCode = $code ?: 'system_error';
            header('Location: ../../register.html?error=' . urlencode($errorCode));
        }
    }
    exit;
}

// GET 请求直接跳回注册页
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        header('Location: ../../register.html');
        exit;
    }
    respond($isAjax, false, '请求方式错误', null, 'invalid_request');
}

// 读取参数
$username      = trim($_POST['username'] ?? '');
$realName      = trim($_POST['real_name'] ?? '');
$password      = $_POST['password'] ?? '';
$confirmPwd    = $_POST['confirm_password'] ?? '';
$email         = trim($_POST['email'] ?? '');
$phone         = trim($_POST['phone'] ?? '');
$role          = trim($_POST['role'] ?? '');

// 必填校验
if ($username === '' || $realName === '' || $password === '' || $confirmPwd === '' || $role === '') {
    respond($isAjax, false, '请填写所有必填项', null, 'incomplete');
}

// 用户名格式：4-20 位字母/数字/下划线
if (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $username)) {
    respond($isAjax, false, '用户名格式不正确（4-20位字母/数字/下划线）', null, 'username_invalid');
}

// 真实姓名：2-20 位（中文/英文/常见符号）
$realNameLen = mb_strlen($realName, 'UTF-8');
if ($realNameLen < 2 || $realNameLen > 20) {
    respond($isAjax, false, '真实姓名长度需在 2-20 个字符之间', null, 'name_required');
}

// 密码强度：6-20 位，必须包含字母 + 数字
if (strlen($password) < 6 || strlen($password) > 20) {
    respond($isAjax, false, '密码长度需在 6-20 位之间', null, 'password_weak');
}
if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
    respond($isAjax, false, '密码必须同时包含字母和数字', null, 'password_weak');
}

// 两次密码一致性
if ($password !== $confirmPwd) {
    respond($isAjax, false, '两次输入的密码不一致', null, 'password_mismatch');
}

// 邮箱（可选，但填写时必须合法）
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond($isAjax, false, '邮箱格式不正确', null, 'email_invalid');
}
// 邮箱长度限制
if (strlen($email) > 100) {
    respond($isAjax, false, '邮箱长度不能超过 100 字符', null, 'email_invalid');
}

// 手机号（可选，但填写时必须是中国大陆 11 位手机号）
if ($phone !== '' && !preg_match('/^1[3-9]\d{9}$/', $phone)) {
    respond($isAjax, false, '手机号格式不正确', null, 'phone_invalid');
}

// 角色白名单：仅允许 student / teacher 自助注册
$allowedRoles = ['student', 'teacher'];
if (!in_array($role, $allowedRoles, true)) {
    respond($isAjax, false, '无效的身份选择（仅支持学生/教师注册）', null, 'role_invalid');
}

$pdo = getDBConnection();
if (!$pdo) {
    error_log('[register] DB connection failed');
    respond($isAjax, false, '数据库连接失败，请稍后重试', null, 'db_failed');
}

try {
    // 检查用户名是否已存在
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        respond($isAjax, false, '该用户名已被占用，请换一个', null, 'username_taken');
    }

    // 密码哈希（bcrypt）
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // 角色策略：
    //   - student：立即激活
    //   - teacher：待审核（status=0），由管理员在后台审核通过
    $status = ($role === 'teacher') ? 0 : 1;

    // 写入用户
    $stmt = $pdo->prepare("
        INSERT INTO users (username, password, real_name, role, email, phone, status, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");
    $stmt->execute([
        $username,
        $hash,
        $realName,
        $role,
        $email !== '' ? $email : null,
        $phone !== '' ? $phone : null,
        $status
    ]);
    $newId = $pdo->lastInsertId();

    // 记录操作日志（若表存在）
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);
        $logDesc = '用户自助注册: ' . $realName . '(' . $username . ') [' . $role . ']';
        $log = $pdo->prepare("
            INSERT INTO operation_logs
                (user_id, username, real_name, role, action, target_type, target_id, target_name, description, ip_address, user_agent)
            VALUES (?, ?, ?, ?, 'create', 'user', ?, ?, ?, ?, ?)
        ");
        // 注册时 session 中还没有 user_id，使用 0 占位
        $log->execute([
            0,
            $username,
            $realName,
            $role,
            $newId,
            $realName,
            $logDesc,
            $ip,
            $ua
        ]);
    } catch (Exception $logErr) {
        // 日志失败不影响注册主流程
        error_log('[register] log write failed: ' . $logErr->getMessage());
    }

    // 构造成功消息
    if ($role === 'teacher') {
        $msg = '注册成功！教师账号需管理员审核通过后方可登录，请耐心等待。';
    } else {
        $msg = '注册成功！3 秒后跳转到登录页...';
    }

    respond($isAjax, true, $msg, 'index.html');

} catch (PDOException $e) {
    // 唯一键冲突兜底（防止并发）
    if ($e->getCode() === '23000') {
        respond($isAjax, false, '该用户名已被占用，请换一个', null, 'username_taken');
    }
    error_log('[register] PDO error: ' . $e->getMessage());
    respond($isAjax, false, '系统错误，请稍后重试', null, 'system_error');
} catch (Exception $e) {
    error_log('[register] error: ' . $e->getMessage());
    respond($isAjax, false, '系统错误，请稍后重试', null, 'system_error');
}
?>