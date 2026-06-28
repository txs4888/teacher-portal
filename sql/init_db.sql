-- ============================================================
-- Teacher Portal 数据库初始化脚本
-- 适用于 MySQL 5.7+ / MariaDB 10.3+
-- 字符集：utf8mb4（支持 emoji 和生僻字）
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS teacher_portal;
CREATE DATABASE teacher_portal DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE teacher_portal;

-- ============================================================
-- 1. 用户表（统一管理 admin / teacher / student 三种角色）
-- ============================================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL COMMENT '登录账号',
    password VARCHAR(255) NOT NULL COMMENT 'bcrypt 哈希',
    role ENUM('admin', 'teacher', 'student') NOT NULL DEFAULT 'student',
    real_name VARCHAR(50) NOT NULL COMMENT '真实姓名',
    email VARCHAR(100),
    phone VARCHAR(20),
    avatar VARCHAR(255),
    status TINYINT DEFAULT 1 COMMENT '1=启用 0=禁用',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 2. 院系列表
-- ============================================================
CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 3. 教师详情表
-- ============================================================
CREATE TABLE teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    teacher_no VARCHAR(50) UNIQUE COMMENT '教师工号',
    department_id INT,
    title VARCHAR(50) COMMENT '职称：教授/副教授/讲师/助教',
    education VARCHAR(50) COMMENT '学历：博士/硕士/本科',
    research_direction VARCHAR(255) COMMENT '研究方向',
    introduction TEXT COMMENT '个人简介',
    office_location VARCHAR(100),
    office_hours VARCHAR(100),
    avatar VARCHAR(255),
    view_count INT DEFAULT 0,
    favorite_count INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
    INDEX idx_department (department_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 4. 课程表
-- ============================================================
CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    teacher_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(50),
    credit DECIMAL(3,1),
    semester VARCHAR(50),
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    INDEX idx_teacher (teacher_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 5. 学生关注教师表
-- ============================================================
CREATE TABLE favorites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    teacher_id INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_student_teacher (student_id, teacher_id),
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    INDEX idx_teacher (teacher_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 6. 评价表（学生对教师的评价 + 教师回复）
-- ============================================================
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    teacher_id INT NOT NULL,
    course_id INT,
    rating TINYINT NOT NULL COMMENT '1-5 星',
    content TEXT NOT NULL,
    reply_content TEXT COMMENT '教师回复',
    reply_at DATETIME,
    status TINYINT DEFAULT 1 COMMENT '1=显示 0=隐藏',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL,
    INDEX idx_teacher (teacher_id),
    INDEX idx_student (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 7. 教学资料表（教师上传的课件/讲义）
-- ============================================================
CREATE TABLE materials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    teacher_id INT NOT NULL,
    course_id INT,
    title VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(20),
    file_size INT,
    download_count INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 8. 公告表
-- ============================================================
CREATE TABLE announcements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    author_id INT NOT NULL,
    is_pinned TINYINT DEFAULT 0,
    status TINYINT DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 9. 系统日志表
-- ============================================================
CREATE TABLE logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(50) NOT NULL,
    target_type VARCHAR(50),
    target_id INT,
    ip VARCHAR(45),
    user_agent TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 10. 关注度 TOP5 手工配置表（用于首页推荐）
-- ============================================================
CREATE TABLE top_teachers_config (
    id INT PRIMARY KEY AUTO_INCREMENT,
    teacher_id INT NOT NULL,
    display_order INT DEFAULT 0,
    UNIQUE KEY uk_teacher (teacher_id),
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 初始数据
-- ============================================================

-- 默认管理员（密码：123456，请登录后立即修改）
-- bcrypt 哈希：$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
INSERT INTO users (username, password, role, real_name) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '系统管理员');

-- 示例院系
INSERT INTO departments (name, code, description) VALUES
('计算机科学与技术', 'CS', '计算机相关学科'),
('数学', 'MATH', '数学基础学科'),
('物理', 'PHYS', '物理学'),
('化学', 'CHEM', '化学');

-- 示例教师账号（密码全部为 123456）
INSERT INTO users (username, password, role, real_name, email) VALUES
('profcsu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', '示例教师', 'teacher@example.com'),
('t6', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', '谭振江', 'tan@example.com'),
('t8', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', '英昌盛', 'ying@example.com');

INSERT INTO teachers (user_id, teacher_no, department_id, title, education, research_direction, introduction, office_location, avatar) VALUES
(2, 'T001', 1, '教授', '博士', '人工智能、机器学习', '从事人工智能研究 20 年，主持国家自然科学基金 3 项。', '计算机楼 A301', 'demo_1.jpg'),
(3, 'T006', 1, '副教授', '博士', '计算机网络', '研究方向：下一代互联网、SDN、网络安全。', '计算机楼 A205', 'demo_2.jpg'),
(4, 'T008', 2, '讲师', '硕士', '应用数学', '主要研究偏微分方程数值解。', '数学楼 B102', 'demo_3.jpg');

-- 示例学生账号
INSERT INTO users (username, password, role, real_name) VALUES
('stu001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', '示例学生');

-- 示例关注度 TOP5（手工配置）
INSERT INTO top_teachers_config (teacher_id, display_order) VALUES
(1, 1), (2, 2), (3, 3);

-- 示例评价
INSERT INTO reviews (student_id, teacher_id, rating, content) VALUES
(5, 1, 5, '老师讲课非常清晰，受益匪浅！'),
(5, 2, 5, '网络方向讲得透彻，项目实战很强。');

-- 示例公告
INSERT INTO announcements (title, content, author_id) VALUES
('欢迎使用教师资料查询系统', '本系统为学生提供教师信息查询、课程查看、评价互动等功能。', 1),
('系统更新公告', 'v2.x 版本已上线，新增关注度 TOP5 推荐和校园地图功能。', 1);

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- 验证
-- ============================================================
SELECT '初始化完成！' AS status;
SELECT COUNT(*) AS users_count FROM users;
SELECT COUNT(*) AS teachers_count FROM teachers;
SELECT COUNT(*) AS reviews_count FROM reviews;