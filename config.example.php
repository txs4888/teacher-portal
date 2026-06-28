<?php
/**
 * Teacher Portal 配置文件（示例）
 * 复制为 config.php 并填入真实信息
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password_here');
define('DB_NAME', 'teacher_portal');
define('DB_CHARSET', 'utf8mb4');

// 上传路径
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('TEACHER_AVATAR_DIR', UPLOAD_DIR . 'teachers/');
define('MATERIAL_DIR', UPLOAD_DIR . 'materials/');

// 系统配置
define('SITE_NAME', '教师资料查询系统');
define('SESSION_LIFETIME', 7200);  // 2 小时
define('DEBUG_MODE', false);

// URL 前缀（部署到子目录时调整）
define('BASE_URL', '/teacher-portal');