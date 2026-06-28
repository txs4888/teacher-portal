# 📚 Teacher Portal · 教师资料查询系统

> 一个面向高校场景的教师信息管理 + 师生互动平台，支持 admin / teacher / student 三种角色，由 [孙骁](https://github.com/) 从零独立设计与开发。

![PHP](https://img.shields.io/badge/PHP-7.3-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7-4479A1?logo=mysql&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-2.4-D22128?logo=apache&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)
![Status](https://img.shields.io/badge/status-active--developed-brightgreen)

---

## ✨ 项目亮点

| 维度 | 数据 |
|---|---|
| 后端接口 | **38+ 个 API**（统一在 `api/` 根目录 + 各角色 `pages/{role}/api/`）|
| 业务页面 | **20+ 个 PHP 页面** |
| 数据库表 | **10 张**（含完整 RBAC + 关注度 + 评价 + 资料上传）|
| CSS | **53KB**（玻璃态 + 暗色 + 8 点间距系统）|
| 部署时长 | **从 0 到上线 8 周** |

---

## 🎯 功能模块

### 👨‍💼 Admin（管理员）
- 教师 / 学生账号管理（增删改查 + 批量导入）
- 院系 / 课程管理
- Dashboard 4 图数据看板（访问量 / 教师活跃度 / 学生关注度 / 课程热度）
- 系统日志查看
- 关注度 TOP5 手工配置

### 👨‍🏫 Teacher（教师）
- 个人主页（3D 倾斜 + 粒子背景）
- 课程管理（增删改查）
- 教学资料上传（PDF/PPT/DOCX/ZIP）
- 评价管理 + 回复
- 关注我的学生列表
- 个人信息编辑

### 👨‍🎓 Student（学生）
- 教师搜索 + 院系筛选 + 关注
- 我的关注列表
- 课程查看 / 课表
- 对教师评价（评分 + 文字）
- Dashboard 个性化推荐
- 关注度 TOP5 教师浏览

### 🌐 通用功能
- 注册 / 登录 / 找回密码
- 校园地图（720yun 集成）
- 全局搜索（教师 / 课程 / 公告）
- 暗色模式切换
- 响应式（PC / Pad）

---

## 🏗️ 技术栈

| 层级 | 技术 |
|---|---|
| 后端 | PHP 7.3（原生，不引入框架）|
| 数据库 | MySQL 5.7（utf8mb4）|
| Web 服务器 | Apache 2.4（`.htaccess` 重写规则）|
| 前端 | 原生 HTML / CSS / JavaScript（无构建工具）|
| 密码 | `password_hash()` bcrypt 算法 |
| 会话 | PHP Session + Cookie |

> **设计哲学**：纯 PHP + 原生前端，**拒绝构建工具**。任何人都能 clone 后直接打开 `index.html` 看效果。

---

## 📂 目录结构

```
teacher-portal/
├── api/                     # 顶层共享 API（36+ 个）
│   ├── get_dashboard_charts.php
│   ├── get_top_teachers.php
│   ├── toggle_favorite.php
│   └── ...
├── pages/                   # 业务页面
│   ├── common/             # 通用页（登录、注册、侧边栏）
│   ├── admin/              # 管理员页面 + 私有 API
│   ├── teacher/            # 教师页面 + 私有 API
│   └── student/            # 学生页面 + 私有 API
├── css/
│   └── style.css           # 53KB，玻璃态 + 暗色
├── js/
│   └── app.js              # 全局 JS
├── images/                 # 静态资源
├── uploads/                 # 用户上传
│   ├── teachers/           # 教师头像（demo_*.jpg 入库）
│   └── materials/          # 教学资料
├── sql/
│   └── init_db.sql         # 一键建库脚本（含示例数据）
├── docs/                   # 项目文档
├── config.example.php      # 配置示例
├── index.html              # 系统首页
├── register.html           # 注册页
└── nginx.conf.example      # Nginx 部署参考
```

---

## 🚀 快速开始

### 1. 环境要求

| 软件 | 版本 |
|---|---|
| PHP | 7.3+ |
| MySQL | 5.7+ / MariaDB 10.3+ |
| Apache | 2.4（推荐）/ Nginx 1.18+ |

### 2. 安装步骤

```bash
# 1. 克隆仓库
git clone https://github.com/your-name/teacher-portal.git
cd teacher-portal

# 2. 创建数据库
mysql -u root -p < sql/init_db.sql

# 3. 复制配置文件
cp config.example.php config.php
# 编辑 config.php 填入你的数据库密码

# 4. 启动 Apache，把项目目录指向 web root
#    例如 DocumentRoot "D:/phpstudy_pro/WWW/teacher-portal"

# 5. 浏览器访问
#    http://localhost/teacher-portal/
```

### 3. 默认账号（**登录后请立即修改密码！**）

| 角色 | 账号 | 密码 |
|---|---|---|
| 管理员 | `admin` | `123456` |
| 教师 | `profcsu` / `t6` / `t8` | `123456` |
| 学生 | `stu001` | `123456` |

---

## 📸 项目截图

> 截图待上传（开发中）

- 🖼️ **首页**：玻璃态登录页 + 校园地图跳转
- 🖼️ **Admin Dashboard**：4 图数据看板
- 🖼️ **Teacher 个人主页**：3D 倾斜卡片 + 粒子背景
- 🖼️ **Student Dashboard**：关注列表 + TOP5 推荐
- 🖼️ **暗色模式**：完整支持

---

## 🔧 技术亮点详解

### 1. Apache Authorization 头转发
PHP 后端通过 `$_SERVER['HTTP_AUTHORIZATION']` 接收 JWT，但 **Apache 默认会 strip 这个头**，必须在 `.htaccess` 中加：
```apache
RewriteCond %{HTTP:Authorization} ^(.+)$
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
```
（详见 `docs/部署说明.md`）

### 2. 数据库 binary-mode 修复
mysqldump 在 Windows 输出可能含 `\0` 字节，导入 Linux 服务器会失败。
解决：服务端用 `mysql --binary-mode=1` 导入，或在 PHP 端用 `fwrite('wb')` 重写 SQL 避免 BOM。

### 3. GBK 字节污染注释
PHP 注释里如果混进了 GBK 编码的中文（`EF BF BD 3F` 字节），`php -l` 会报语法错误。
解决：用 `mb_detect_encoding()` + `iconv('GBK', 'UTF-8//IGNORE', $code)` 强制清洗。

### 4. 三角色 RBAC
通过 `users.role` 字段 + `$_SESSION['role']` + 前端按 `keys` 字段过滤菜单。
权限最小化原则：admin 只能看管理菜单，teacher 只能看教学菜单。

### 5. 玻璃态 + 暗色 + 8 点间距
所有页面统一设计 token：
- 颜色：`--text-secondary: #334155`、`--text-tertiary: #64748b`（比常规 WCAG AA 更严的对比度）
- 间距：`4 / 8 / 12 / 16 / 24 / 32 / 48 / 64 px`
- 阴影：`shadow-sm / shadow-md / shadow-lg` 三档
- 圆角：`4 / 8 / 12 / 16 px`

---

## 🛣️ Roadmap

- [ ] 教师个人主页动态生成（基于 personal-intro 粒子模板）
- [ ] 移动端 PWA 化
- [ ] 消息通知系统（WebSocket）
- [ ] Excel / PDF 导出
- [ ] 多语言支持（中 / 英）
- [ ] Docker 一键部署

---

## 📜 License

MIT License - 详见 [LICENSE](LICENSE) 文件

---

## 👨‍💻 作者

**孙骁** · 数据科学与大数据技术专业 · 大二在读

- 📧 Email: your-email@example.com
- 🐙 GitHub: [@your-name](https://github.com/your-name)
- 📝 博客: [CSDN](https://blog.csdn.net/your-name) · [掘金](https://juejin.cn/user/your-id)

> "实战派，讨厌假大空，喜欢命令+原理。" —— 这是我做项目的信条。

---

## 🙏 致谢

- 数据来源：教师 / 学生的真实使用反馈
- UI 灵感：Glassmorphism 设计趋势
- 框架选择：**拒绝引入框架**，保持代码可读性

---

⭐ **如果这个项目对你有帮助，请给一个 Star！**