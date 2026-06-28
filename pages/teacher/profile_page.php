<?php
/**
 * 教师简介页面 - 独立页面，可分享访问
 */
require_once '../../config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$pdo = getDBConnection();
if (!$pdo) {
    die('数据库连接失败');
}

$stmt = $pdo->prepare("
    SELECT t.*, d.name as department_name
    FROM teachers t
    LEFT JOIN departments d ON t.department_id = d.id
    WHERE t.id = ?
");
$stmt->execute([$id]);
$teacher = $stmt->fetch();

if (!$teacher) {
    die('未找到该教师');
}

// 获取教师课程
$coursesStmt = $pdo->prepare("
    SELECT id, name, code, credit, semester, weekday, start_section, end_section, location, capacity, current_count, description
    FROM courses
    WHERE teacher_id = ? AND status = 1
");
$coursesStmt->execute([$id]);
$courses = $coursesStmt->fetchAll();

// 解析星期
$weekdays = ['', '周一', '周二', '周三', '周四', '周五', '周六', '周日'];

// 获取关注人数
$favStmt = $pdo->prepare("SELECT COUNT(*) FROM favorites WHERE teacher_id = ?");
$favStmt->execute([$id]);
$followCount = $favStmt->fetchColumn();

// 检查当前登录学生是否已关注
$isFollowing = false;
$studentId = $_SESSION['user_id'] ?? null;
$studentRole = $_SESSION['role'] ?? null;
if ($studentId && $studentRole === 'student') {
    $checkFav = $pdo->prepare("SELECT id FROM favorites WHERE student_id = ? AND teacher_id = ?");
    $checkFav->execute([$studentId, $id]);
    $isFollowing = $checkFav->fetchColumn() ? true : false;
}

$photoUrl = $teacher['photo'] ? '../../uploads/' . $teacher['photo'] : null;
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($teacher['name']); ?> - 教师简介</title>
  <link rel="stylesheet" href="../../css/style.css">
  <style>
    /* ===== 兼容变量定义（补齐 v2.0 CSS 中未提供的旧变量） ===== */
    :root {
      --white: #ffffff;
      --dark: #0f172a;
      --gray-50: #f8fafc;
      --gray-100: #f1f5f9;
      --gray-200: #e2e8f0;
      --gray-300: #cbd5e1;
      --gray-500: #64748b;
      --gray-600: #475569;
      --gray-700: #334155;
      --shadow: 0 2px 8px rgba(15, 23, 42, 0.06), 0 1px 2px rgba(15, 23, 42, 0.04);
    }

    body {
      background: url('../../images/1.jpg') center/cover no-repeat fixed;
      min-height: 100vh;
    }

    .profile-container {
      max-width: 960px;
      margin: 0 auto;
      padding: 30px 20px;
    }

    /* 返回导航 */
    .back-bar {
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .back-bar a {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: var(--gray-700);
      font-size: 0.9rem;
      text-decoration: none;
      padding: 8px 16px;
      background: var(--white);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      transition: all 0.2s;
    }
    .back-bar a:hover { background: var(--gray-100); color: var(--primary); }

    .action-btns { display: flex; gap: 10px; }
    .action-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 18px;
      border-radius: var(--radius);
      font-size: 0.9rem;
      cursor: pointer;
      border: none;
      transition: all 0.2s;
      text-decoration: none;
    }
    .action-btn.follow-btn {
      background: var(--primary);
      color: var(--white);
    }
    .action-btn.follow-btn:hover { opacity: 0.9; }
    .action-btn.follow-btn.followed {
      background: var(--gray-200);
      color: var(--gray-700);
    }
    .action-btn.share-btn {
      background: var(--white);
      color: var(--gray-700);
      box-shadow: var(--shadow);
    }
    .action-btn.share-btn:hover { background: var(--gray-100); }

    /* 头部卡片 */
    .profile-header {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
      border-radius: var(--radius-lg);
      padding: 40px;
      color: var(--white);
      display: flex;
      align-items: center;
      gap: 30px;
      margin-bottom: 25px;
      position: relative;
      overflow: hidden;
    }
    .profile-header::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -10%;
      width: 300px;
      height: 300px;
      background: rgba(255,255,255,0.05);
      border-radius: 50%;
    }
    .profile-header::after {
      content: '';
      position: absolute;
      bottom: -30%;
      right: 5%;
      width: 200px;
      height: 200px;
      background: rgba(255,255,255,0.03);
      border-radius: 50%;
    }

    .profile-photo {
      width: 140px;
      height: 140px;
      border-radius: 50%;
      background: rgba(255,255,255,0.15);
      border: 4px solid rgba(255,255,255,0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 56px;
      flex-shrink: 0;
      position: relative;
      z-index: 1;
      overflow: hidden;
    }
    .profile-photo img { width: 100%; height: 100%; object-fit: cover; }

    .profile-info { position: relative; z-index: 1; flex: 1; }
    .profile-info h1 { font-size: 2rem; margin-bottom: 8px; font-weight: 700; }
    .profile-info .profile-title { font-size: 1.1rem; opacity: 0.9; margin-bottom: 12px; }
    .profile-info .profile-dept {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(255,255,255,0.15);
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 0.85rem;
    }
    .profile-info .profile-dept .icon { font-size: 16px; }

    .profile-header-right {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 12px;
      position: relative;
      z-index: 1;
    }
    .follow-badge {
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(255,255,255,0.15);
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 0.85rem;
    }
    .follow-badge .count { font-size: 1.2rem; font-weight: 700; }

    /* 内容区 */
    .profile-section {
      background: #ffffff;
      border-radius: var(--radius-lg);
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08), 0 1px 3px rgba(15, 23, 42, 0.04);
      margin-bottom: 24px;
      overflow: hidden;
      border: 1px solid rgba(99, 102, 241, 0.08);
    }
    .profile-section-header {
      padding: 18px 25px;
      border-bottom: 1px solid var(--gray-200);
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--dark);
    }
    .profile-section-header .icon { font-size: 20px; }
    .profile-section-body { padding: 25px; }

    /* 基本信息网格 */
    .info-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }
    .info-item { display: flex; align-items: flex-start; gap: 12px; }
    .info-item .info-icon {
      width: 40px;
      height: 40px;
      border-radius: var(--radius);
      background: var(--gray-100);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
    }
    .info-item .info-text .info-label { font-size: 0.75rem; color: var(--gray-500); margin-bottom: 2px; }
    .info-item .info-text .info-value { font-size: 0.95rem; color: var(--dark); }
    .info-item .info-text .info-value a { color: var(--primary); text-decoration: none; }
    .info-item .info-text .info-value a:hover { text-decoration: underline; }

    /* 研究方向标签 */
    .research-tags { display: flex; flex-wrap: wrap; gap: 10px; }
    .research-tag {
      background: linear-gradient(135deg, rgba(26,115,232,0.1) 0%, rgba(26,115,232,0.05) 100%);
      color: var(--primary);
      padding: 8px 18px;
      border-radius: 20px;
      font-size: 0.9rem;
      border: 1px solid rgba(26,115,232,0.15);
    }

    /* 个人简介 */
    .bio-text { font-size: 1rem; line-height: 1.8; color: var(--gray-700); white-space: pre-wrap; }

    /* 课程列表 */
    .course-list { display: flex; flex-direction: column; gap: 15px; }
    .course-card {
      border: 1px solid var(--gray-200);
      border-radius: var(--radius);
      padding: 20px;
      transition: all 0.2s;
    }
    .course-card:hover { border-color: var(--primary); box-shadow: 0 2px 12px rgba(26,115,232,0.1); }
    .course-card .course-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
    .course-card .course-name { font-size: 1.1rem; font-weight: 600; color: var(--dark); }
    .course-card .course-code {
      font-size: 0.8rem; color: var(--gray-500); background: var(--gray-100); padding: 3px 10px; border-radius: 4px;
    }
    .course-card .course-meta { display: flex; flex-wrap: wrap; gap: 15px; font-size: 0.85rem; color: var(--gray-700); }
    .course-card .course-meta span { display: inline-flex; align-items: center; gap: 5px; }
    .course-card .course-desc { margin-top: 10px; font-size: 0.9rem; color: var(--gray-500); }

    /* 学术成果 - 时间线样式 */
    .achievement-timeline { position: relative; padding-left: 20px; }
    .achievement-timeline::before {
      content: '';
      position: absolute;
      left: 7px;
      top: 5px;
      bottom: 5px;
      width: 2px;
      background: linear-gradient(180deg, var(--primary), rgba(26,115,232,0.2));
      border-radius: 2px;
    }
    .achievement-item { position: relative; margin-bottom: 24px; padding-left: 24px; }
    .achievement-item::before {
      content: '';
      position: absolute;
      left: 0;
      top: 6px;
      width: 16px;
      height: 16px;
      border-radius: 50%;
      background: var(--white);
      border: 3px solid var(--primary);
      box-shadow: 0 0 0 4px rgba(26,115,232,0.1);
    }
    .achievement-item:last-child { margin-bottom: 0; }
    .achievement-item h4 {
      font-size: 0.95rem;
      color: var(--gray-700);
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .achievement-item h4 .icon { font-size: 16px; }
    .achievement-item ul {
      list-style: none;
      padding: 0;
      background: var(--gray-50);
      border-radius: var(--radius);
      padding: 12px 16px;
    }
    .achievement-item li {
      padding: 6px 0;
      border-bottom: 1px dashed var(--gray-200);
      color: var(--gray-700);
      font-size: 0.88rem;
      display: flex;
      align-items: flex-start;
      gap: 8px;
    }
    .achievement-item li:last-child { border-bottom: none; padding-bottom: 0; }
    .achievement-item li::before {
      content: '•';
      color: var(--primary);
      font-weight: 700;
      margin-top: 1px;
    }

    /* 荣誉卡片 */
    .awards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
    .award-card {
      background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
      border: 1px solid #f59e0b;
      border-radius: var(--radius);
      padding: 16px;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .award-card .award-icon {
      width: 44px;
      height: 44px;
      background: #f59e0b;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
      color: white;
    }
    .award-card .award-text { flex: 1; font-size: 0.9rem; color: #92400e; font-weight: 500; line-height: 1.4; }

    /* 空状态 */
    .empty-state { text-align: center; padding: 40px; color: var(--gray-500); }
    .empty-state .icon { font-size: 48px; margin-bottom: 15px; opacity: 0.5; }

    /* Toast 提示 */
    .toast {
      position: fixed;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%) translateY(100px);
      background: var(--dark);
      color: var(--white);
      padding: 12px 24px;
      border-radius: var(--radius);
      font-size: 0.9rem;
      opacity: 0;
      transition: all 0.3s;
      z-index: 9999;
    }
    .toast.show { transform: translateX(-50%) translateY(0); opacity: 1; }

    /* ========== 评价模块样式 ========== */
    .rating-summary {
      display: flex;
      align-items: center;
      gap: 20px;
      padding: 20px;
      background: var(--gray-50);
      border-radius: var(--radius);
      margin-bottom: 20px;
    }
    .rating-summary .rating-score {
      text-align: center;
    }
    .rating-summary .rating-score .score-num {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--primary);
      line-height: 1;
    }
    .rating-summary .rating-score .score-label {
      font-size: 0.75rem;
      color: var(--gray-500);
      margin-top: 4px;
    }
    .rating-summary .rating-bars {
      flex: 1;
    }
    .rating-summary .rating-bar-row {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.8rem;
      color: var(--gray-600);
      margin-bottom: 4px;
    }
    .rating-summary .rating-bar-row .bar {
      flex: 1;
      height: 8px;
      background: var(--gray-200);
      border-radius: 4px;
      overflow: hidden;
    }
    .rating-summary .rating-bar-row .bar-fill {
      height: 100%;
      background: linear-gradient(90deg, var(--primary), var(--primary-light));
      border-radius: 4px;
    }
    .rating-summary .rating-bar-row .bar-count {
      width: 20px;
      text-align: right;
      font-size: 0.75rem;
      color: var(--gray-500);
    }

    /* 评价表单 */
    .review-form-card {
      background: var(--gray-50);
      border-radius: var(--radius);
      padding: 20px;
      margin-bottom: 20px;
    }
    .review-form-card h4 {
      font-size: 0.95rem;
      color: var(--gray-700);
      margin-bottom: 15px;
    }
    .review-form-card .form-group {
      margin-bottom: 12px;
    }
    .review-form-card label {
      font-size: 0.85rem;
      color: var(--gray-600);
      margin-bottom: 6px;
      display: block;
    }
    .star-rating {
      display: flex;
      gap: 6px;
      flex-direction: row-reverse;
      justify-content: flex-end;
    }
    .star-rating input { display: none; }
    .star-rating label {
      font-size: 1.4rem;
      cursor: pointer;
      color: var(--gray-300);
      transition: color 0.2s;
    }
    .star-rating label:hover,
    .star-rating label:hover ~ label,
    .star-rating input:checked ~ label {
      color: #f59e0b;
    }
    .review-form-card .form-control {
      width: 100%;
      padding: 10px 14px;
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius);
      font-size: 0.9rem;
      resize: vertical;
      min-height: 80px;
    }
    .review-form-card .form-control:focus {
      border-color: var(--primary);
      outline: none;
    }
    .review-submit-btn {
      background: var(--primary);
      color: white;
      border: none;
      padding: 10px 24px;
      border-radius: var(--radius);
      font-size: 0.9rem;
      cursor: pointer;
      margin-top: 10px;
    }
    .review-submit-btn:hover { opacity: 0.9; }

    /* 评价列表 */
    .review-list { display: flex; flex-direction: column; gap: 16px; }
    .review-item {
      border: 1px solid var(--gray-200);
      border-radius: var(--radius);
      padding: 18px;
      transition: all 0.2s;
    }
    .review-item:hover { border-color: var(--gray-300); }
    .review-item .review-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 10px;
    }
    .review-item .review-author {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .review-item .review-author .avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: linear-gradient(135deg, #bfdbfe, #60a5fa);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      color: white;
      font-weight: 600;
    }
    .review-item .review-author .name {
      font-weight: 600;
      font-size: 0.9rem;
      color: var(--dark);
    }
    .review-item .review-author .date {
      font-size: 0.75rem;
      color: var(--gray-500);
    }
    .review-item .review-stars {
      color: #f59e0b;
      font-size: 0.9rem;
    }
    .review-item .review-content {
      font-size: 0.9rem;
      color: var(--gray-700);
      line-height: 1.6;
      margin-bottom: 10px;
      white-space: pre-wrap;
    }
    .review-item .review-reply {
      background: var(--gray-50);
      border-left: 3px solid var(--primary);
      padding: 10px 14px;
      border-radius: 0 var(--radius) var(--radius) 0;
      font-size: 0.85rem;
      color: var(--gray-700);
      white-space: pre-wrap;
    }
    .review-item .review-reply-label {
      font-size: 0.75rem;
      color: var(--primary);
      font-weight: 600;
      margin-bottom: 4px;
    }
    .review-item .reply-time {
      font-size: 0.7rem;
      color: var(--gray-500);
      margin-top: 4px;
    }
    .review-item .no-reviews {
      text-align: center;
      padding: 30px;
      color: var(--gray-500);
      font-size: 0.9rem;
    }

    @media (max-width: 768px) {
      .profile-header { flex-direction: column; text-align: center; padding: 30px 20px; }
      .profile-photo { width: 120px; height: 120px; font-size: 48px; }
      .profile-info h1 { font-size: 1.6rem; }
      .profile-header-right { align-items: center; }
    }

    /* 课程资料弹窗 */
    .modal-overlay {
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.5);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s;
    }
    .modal-overlay.show { opacity: 1; visibility: visible; }
    .modal-box {
      background: var(--white);
      border-radius: var(--radius-lg);
      width: 90%;
      max-width: 600px;
      max-height: 80vh;
      display: flex;
      flex-direction: column;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
      transform: translateY(20px);
      transition: transform 0.3s;
    }
    .modal-overlay.show .modal-box { transform: translateY(0); }
    .modal-header {
      padding: 20px 24px;
      border-bottom: 1px solid var(--gray-200);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-shrink: 0;
    }
    .modal-header h3 { font-size: 1.1rem; font-weight: 600; color: var(--dark); margin: 0; }
    .close-btn {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      border: none;
      background: var(--gray-100);
      font-size: 20px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gray-500);
      transition: all 0.2s;
    }
    .close-btn:hover { background: var(--gray-200); color: var(--dark); }
    .modal-body {
      padding: 24px;
      overflow-y: auto;
      flex: 1;
    }
  </style>
</head>
<body>
  <div class="profile-container">
    <!-- 返回 + 操作按钮 -->
    <div class="back-bar">
      <a href="#" id="backBtn">← 返回上一页</a>
      <div class="action-btns">
        <?php if ($studentRole === 'student'): ?>
          <button class="action-btn follow-btn <?php echo $isFollowing ? 'followed' : ''; ?>" id="followBtn" onclick="toggleFollow()">
            <?php echo $isFollowing ? '⭐ 已关注' : '☆ 关注'; ?>
          </button>
        <?php elseif (!$studentRole): ?>
          <a href="../../index.html" class="action-btn follow-btn">登录后关注</a>
        <?php endif; ?>
        <button class="action-btn share-btn" onclick="shareProfile()">🔗 分享</button>
      </div>
    </div>

    <!-- 头部信息 -->
    <div class="profile-header">
      <div class="profile-photo">
        <?php if ($photoUrl): ?>
          <img src="<?php echo htmlspecialchars($photoUrl); ?>" alt="<?php echo htmlspecialchars($teacher['name']); ?>">
        <?php else: ?>
          👨‍🏫
        <?php endif; ?>
      </div>
      <div class="profile-info">
        <h1><?php echo htmlspecialchars($teacher['name']); ?></h1>
        <div class="profile-title"><?php echo htmlspecialchars($teacher['title'] ?: '教师'); ?></div>
        <div class="profile-dept">
          <span class="icon">🏛️</span>
          <?php echo htmlspecialchars($teacher['department_name'] ?: '未分配院系'); ?>
        </div>
      </div>
      <div class="profile-header-right">
        <div class="follow-badge">
          <span class="count" id="followCountNum"><?php echo $followCount; ?></span>
          <span>人关注</span>
        </div>
      </div>
    </div>

    <!-- 基本信息 -->
    <div class="profile-section">
      <div class="profile-section-header">
        <span class="icon">📋</span> 基本信息
      </div>
      <div class="profile-section-body">
        <div class="info-grid">
          <?php if ($teacher['position']): ?>
          <div class="info-item">
            <div class="info-icon">💼</div>
            <div class="info-text">
              <div class="info-label">职务</div>
              <div class="info-value"><?php echo htmlspecialchars($teacher['position']); ?></div>
            </div>
          </div>
          <?php endif; ?>
          <?php if ($teacher['education']): ?>
          <div class="info-item">
            <div class="info-icon">🎓</div>
            <div class="info-text">
              <div class="info-label">学历</div>
              <div class="info-value"><?php echo htmlspecialchars($teacher['education']); ?></div>
            </div>
          </div>
          <?php endif; ?>
          <?php if ($teacher['email']): ?>
          <div class="info-item">
            <div class="info-icon">📧</div>
            <div class="info-text">
              <div class="info-label">邮箱</div>
              <div class="info-value"><a href="mailto:<?php echo htmlspecialchars($teacher['email']); ?>"><?php echo htmlspecialchars($teacher['email']); ?></a></div>
            </div>
          </div>
          <?php endif; ?>
          <?php if ($teacher['personal_page']): ?>
          <div class="info-item">
            <div class="info-icon">🌐</div>
            <div class="info-text">
              <div class="info-label">个人主页</div>
              <div class="info-value"><a href="<?php echo htmlspecialchars($teacher['personal_page']); ?>" target="_blank">访问主页 →</a></div>
            </div>
          </div>
          <?php endif; ?>
          <?php if ($teacher['office_location']): ?>
          <div class="info-item">
            <div class="info-icon">📍</div>
            <div class="info-text">
              <div class="info-label">办公室</div>
              <div class="info-value"><?php echo htmlspecialchars($teacher['office_location']); ?></div>
            </div>
          </div>
          <?php endif; ?>
          <?php if ($teacher['office_phone']): ?>
          <div class="info-item">
            <div class="info-icon">📞</div>
            <div class="info-text">
              <div class="info-label">办公电话</div>
              <div class="info-value"><?php echo htmlspecialchars($teacher['office_phone']); ?></div>
            </div>
          </div>
          <?php endif; ?>
          <div class="info-item">
            <div class="info-icon">⭐</div>
            <div class="info-text">
              <div class="info-label">关注学生</div>
              <div class="info-value"><?php echo $followCount; ?> 人</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 研究方向 -->
    <?php if ($teacher['research_area']): ?>
    <div class="profile-section">
      <div class="profile-section-header">
        <span class="icon">🔬</span> 研究方向
      </div>
      <div class="profile-section-body">
        <div class="research-tags">
          <?php
          $areas = array_filter(array_map('trim', explode(',', $teacher['research_area'])));
          foreach ($areas as $area):
          ?>
            <span class="research-tag"><?php echo htmlspecialchars($area); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- 个人简介 -->
    <?php if ($teacher['introduction']): ?>
    <div class="profile-section">
      <div class="profile-section-header">
        <span class="icon">📝</span> 个人简介
        <?php if ($teacher['id'] == 95): ?>
        <a href="javascript:void(0);" onclick="window.open('../../personal-intro/1.html','_blank')" style="margin-left:auto;padding:6px 16px;background:var(--primary);color:white;border-radius:var(--radius);font-size:0.85rem;text-decoration:none;font-weight:500;display:inline-flex;align-items:center;gap:6px;">🎨 查看详细介绍 →</a>
        <?php endif; ?>
      </div>
      <div class="profile-section-body">
        <p class="bio-text"><?php echo htmlspecialchars($teacher['introduction']); ?></p>
      </div>
    </div>
    <?php endif; ?>

    <!-- 教授课程 -->
    <div class="profile-section">
      <div class="profile-section-header">
        <span class="icon">📚</span> 教授课程
        <?php if (count($courses) > 0): ?>
          <span style="font-size:0.85rem;font-weight:normal;color:var(--gray-500);margin-left:auto;">共 <?php echo count($courses); ?> 门</span>
        <?php endif; ?>
      </div>
      <div class="profile-section-body">
        <?php if (count($courses) > 0): ?>
          <div class="course-list">
            <?php foreach ($courses as $c): ?>
              <?php
                $wd = $weekdays[$c['weekday']] ?? '未知';
                $timeSlot = "{$c['start_section']}-{$c['end_section']}节";
              ?>
              <div class="course-card">
                <div class="course-header">
                  <span class="course-name"><?php echo htmlspecialchars($c['name']); ?></span>
                  <?php if ($c['code']): ?>
                    <span class="course-code"><?php echo htmlspecialchars($c['code']); ?></span>
                  <?php endif; ?>
                </div>
                <div class="course-meta">
                  <span>📅 <?php echo $wd . ' ' . $timeSlot; ?></span>
                  <button type="button" class="btn btn-sm btn-outline" onclick="showCourseMaterials(<?php echo (int)($c['id'] ?? 0); ?>, this.dataset.cname)" data-cname="<?php echo htmlspecialchars($c['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" style="padding:3px 10px;font-size:0.8rem;margin-left:4px;">📂 课程资料</button>
                  <?php if ($c['location']): ?>
                   <span>📍 <?php echo htmlspecialchars($c['location']); ?></span>
                  <?php endif; ?>
                  <?php if ($c['credit']): ?>
                    <span>⭐ <?php echo $c['credit']; ?> 学分</span>
                  <?php endif; ?>
                  <?php if ($c['capacity']): ?>
                   <span>👥 <?php echo $c['current_count']; ?>/<?php echo $c['capacity']; ?></span>
                  <?php endif; ?>
                  <?php if ($c['semester']): ?>
                   <span>📆 <?php echo htmlspecialchars($c['semester']); ?></span>
                  <?php endif; ?>
                </div>
                <?php if ($c['description']): ?>
                  <div class="course-desc"><?php echo htmlspecialchars($c['description']); ?></div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="empty-state">
            <div class="icon">📚</div>
            <div>暂无课程信息</div>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- 学术成果 -->
    <?php if ($teacher['achievements'] || $teacher['research_projects'] || $teacher['awards']): ?>
    <div class="profile-section">
      <div class="profile-section-header">
        <span class="icon">🏆</span> 学术成果
      </div>
      <div class="profile-section-body">
        <?php if ($teacher['achievements'] || $teacher['research_projects']): ?>
          <div class="achievement-timeline">
            <?php if ($teacher['achievements']): ?>
              <div class="achievement-item">
                <h4><span class="icon">📄</span> 发表论文 / 学术成果</h4>
                <ul>
                  <?php
                  $items = array_filter(array_map('trim', explode("\n", $teacher['achievements'])));
                  foreach ($items as $item):
                  ?>
                    <li><?php echo htmlspecialchars($item); ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <?php if ($teacher['research_projects']): ?>
              <div class="achievement-item">
                <h4><span class="icon">🔬</span> 科研项目</h4>
                <ul>
                  <?php
                  $items = array_filter(array_map('trim', explode("\n", $teacher['research_projects'])));
                  foreach ($items as $item):
                  ?>
                    <li><?php echo htmlspecialchars($item); ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if ($teacher['awards']): ?>
          <div class="awards-grid">
            <?php
            $awards = array_filter(array_map('trim', explode("\n", $teacher['awards'])));
            foreach ($awards as $award):
            ?>
              <div class="award-card">
                <div class="award-icon">🏅</div>
                <div class="award-text"><?php echo htmlspecialchars($award); ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- 学生评价 -->
    <div class="profile-section" id="reviewsSection">
      <div class="profile-section-header">
        <span class="icon">⭐</span> 学生评价
        <span id="reviewCountLabel" style="font-size:0.85rem;font-weight:normal;color:var(--gray-500);margin-left:8px;"></span>
      </div>
      <div class="profile-section-body">
        <!-- 评分概览 -->
        <div class="rating-summary" id="ratingSummary" style="display:none;">
          <div class="rating-score">
            <div class="score-num" id="avgRatingNum">0.0</div>
            <div class="score-label"><span id="totalReviewNum">0</span> 人评价</div>
          </div>
          <div class="rating-bars" id="ratingBars"></div>
        </div>

        <!-- 评价表单 -->
        <?php if ($studentRole === 'student'): ?>
        <div class="review-form-card" id="reviewFormCard">
          <h4>✏️ 写评价</h4>
          <div class="form-group">
            <label>评分</label>
            <div class="star-rating">
              <input type="radio" name="rating" id="star5" value="5"><label for="star5">★</label>
              <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
              <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
              <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
              <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
            </div>
          </div>
          <div class="form-group">
            <label>评价内容</label>
            <textarea id="reviewContent" class="form-control" placeholder="分享你的学习体验，帮助其他同学更好地了解这位老师..."></textarea>
          </div>
          <button class="review-submit-btn" onclick="submitReview()">提交评价</button>
        </div>
        <?php elseif (!$studentRole): ?>
        <div style="text-align:center;padding:15px;color:var(--gray-500);font-size:0.9rem;background:var(--gray-50);border-radius:var(--radius);margin-bottom:15px;">
          <a href="../../index.html" style="color:var(--primary);">登录</a> 后可参与评价
        </div>
        <?php endif; ?>

        <!-- 评价列表 -->
        <div class="review-list" id="reviewList">
          <div class="no-reviews" id="noReviews">加载中...</div>
        </div>
      </div>
    </div>
  </div>

  <!-- 课程资料弹窗 -->
  <div class="modal-overlay" id="materialsModal">
    <div class="modal-box" style="max-width:600px;">
      <div class="modal-header">
        <h3 id="materialsModalTitle">课程资料</h3>
        <button class="close-btn" onclick="closeMaterialsModal()">×</button>
      </div>
      <div class="modal-body" id="materialsModalBody">
        <div class="text-center text-muted">加载中...</div>
      </div>
    </div>
  </div>

  <script>
    var teacherId = <?php echo $id; ?>;
    var isFollowing = <?php echo $isFollowing ? 'true' : 'false'; ?>;
    var studentRole = '<?php echo $studentRole; ?>';

    document.getElementById('backBtn').addEventListener('click', function(e) {
      e.preventDefault();
      if (document.referrer && document.referrer.indexOf(location.host) !== -1) {
        location.href = document.referrer;
      } else {
        location.href = '../student/teachers.php';
      }
    });

    function toggleFollow() {
      if (studentRole !== 'student') {
        showToast('请先登录后关注');
        return;
      }
      var btn = document.getElementById('followBtn');
      var action = isFollowing ? 'unfavorite' : 'favorite';
      fetch('../../api/toggle_favorite.php?teacher_id=' + teacherId)
        .then(function(r) { return r.json(); })
        .then(function(data) {
          if (data.success) {
            isFollowing = !isFollowing;
            btn.className = 'action-btn follow-btn ' + (isFollowing ? 'followed' : '');
            btn.innerHTML = isFollowing ? '⭐ 已关注' : '☆ 关注';
            var badge = document.getElementById('followCountNum');
            if (badge) {
              var current = parseInt(badge.textContent);
              badge.textContent = isFollowing ? current + 1 : current - 1;
            }
            showToast(isFollowing ? '关注成功！' : '已取消关注');
          } else {
            showToast(data.message || '操作失败');
          }
        })
        .catch(function() { showToast('网络错误'); });
    }

    function shareProfile() {
      var url = location.href;
      if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(function() {
          showToast('链接已复制到剪贴板！');
        });
      } else {
        prompt('复制链接分享', url);
      }
    }

    function showToast(msg) {
      var existing = document.querySelector('.toast');
      if (existing) existing.remove();
      var toast = document.createElement('div');
      toast.className = 'toast';
      toast.textContent = msg;
      document.body.appendChild(toast);
      setTimeout(function() { toast.classList.add('show'); }, 10);
      setTimeout(function() {
        toast.classList.remove('show');
        setTimeout(function() { toast.remove(); }, 300);
      }, 2000);
    }

    // ========== 评价相关 ==========
    var myRating = 0;

    function loadReviews() {
      fetch('../../api/get_reviews.php?teacher_id=' + teacherId)
        .then(function(r) { return r.json(); })
        .then(function(data) {
          if (!data || !data.success) {
            document.getElementById('reviewList').innerHTML = '<div class="no-reviews">加载失败</div>';
            return;
          }
          var reviews = data.data || [];

          // 动态计算统计
          var stats = { total: reviews.length, star1: 0, star2: 0, star3: 0, star4: 0, star5: 0, avg_rating: 0 };
          var sumRating = 0;
          reviews.forEach(function(r) {
            sumRating += parseInt(r.rating) || 0;
            var k = 'star' + r.rating;
            if (stats[k] !== undefined) stats[k]++;
          });
          stats.avg_rating = reviews.length ? (sumRating / reviews.length).toFixed(1) : '0.0';

          document.getElementById('reviewCountLabel').textContent = '共 ' + stats.total + ' 条';
          document.getElementById('totalReviewNum').textContent = stats.total;

          if (stats.total > 0) {
            document.getElementById('avgRatingNum').textContent = stats.avg_rating;
            document.getElementById('ratingSummary').style.display = 'flex';
            renderRatingBars(stats);
          } else {
            document.getElementById('ratingSummary').style.display = 'none';
          }

          if (reviews.length === 0) {
            document.getElementById('reviewList').innerHTML = '<div class="no-reviews">暂无评价，来做第一个评价的人吧！</div>';
            return;
          }

          var html = '';
          for (var i = 0; i < reviews.length; i++) {
            var r = reviews[i];
            var stars = '';
            for (var s = 1; s <= 5; s++) {
              stars += s <= r.rating ? '★' : '☆';
            }
            var initials = r.student_name ? r.student_name.substr(0, 1) : '?';
            var date = r.created_at ? r.created_at.substr(0, 10) : '';
            html += '<div class="review-item">' +
              '<div class="review-header">' +
                '<div class="review-author">' +
                  '<div class="avatar">' + initials + '</div>' +
                  '<div><div class="name">' + escapeHtml(r.student_name || '匿名') + '</div>' +
                  '<div class="date">' + date + '</div></div>' +
                '</div>' +
                '<div class="review-stars">' + stars + '</div>' +
              '</div>' +
              '<div class="review-content">' + escapeHtml(r.content || '') + '</div>';

            if (r.reply) {
              var replyDate = r.replied_at ? r.replied_at.substr(0, 10) : '';
              html += '<div class="review-reply">' +
                '<div class="review-reply-label">👨‍🏫 教师回复</div>' +
                '<div>' + escapeHtml(r.reply) + '</div>' +
                '<div class="reply-time">' + replyDate + '</div>' +
              '</div>';
            }
            html += '</div>';
          }
          document.getElementById('reviewList').innerHTML = html;
        })
        .catch(function() {
          document.getElementById('reviewList').innerHTML = '<div class="no-reviews">加载失败</div>';
        });
    }

    function renderRatingBars(stats) {
      var bars = [
        { stars: 5, count: stats.star5 },
        { stars: 4, count: stats.star4 },
        { stars: 3, count: stats.star3 },
        { stars: 2, count: stats.star2 },
        { stars: 1, count: stats.star1 }
      ];
      var total = stats.total || 1;
      var html = '';
      for (var i = 0; i < bars.length; i++) {
        var pct = Math.round((bars[i].count / total) * 100);
        html += '<div class="rating-bar-row">' +
          '<span>' + bars[i].stars + '星</span>' +
          '<div class="bar"><div class="bar-fill" style="width:' + pct + '%"></div></div>' +
          '<span class="bar-count">' + bars[i].count + '</span>' +
        '</div>';
      }
      document.getElementById('ratingBars').innerHTML = html;
    }

    function submitReview() {
      var rating = document.querySelector('input[name="rating"]:checked');
      var content = document.getElementById('reviewContent').value.trim();
      if (!rating) { showToast('请选择评分'); return; }
      if (!content) { showToast('请填写评价内容'); return; }

      var formData = new FormData();
      formData.append('teacher_id', teacherId);
      formData.append('rating', rating.value);
      formData.append('content', content);

      fetch('../../api/save_review.php', { method: 'POST', body: formData })
        .then(function(r) { return r.json(); })
        .then(function(data) {
          showToast(data.message);
          if (data.success) {
            document.getElementById('reviewContent').value = '';
            document.querySelectorAll('input[name="rating"]').forEach(function(r) { r.checked = false; });
            loadReviews();
          }
        })
        .catch(function() { showToast('网络错误'); });
    }

    // 页面加载时获取评价
    document.addEventListener('DOMContentLoaded', function() {
      loadReviews();
    });

    // ========== 课程资料 ==========
    function showCourseMaterials(courseId, courseName) {
      document.getElementById('materialsModalTitle').textContent = '📂 ' + courseName + ' - 课程资料';
      document.getElementById('materialsModal').classList.add('show');
      var body = document.getElementById('materialsModalBody');
      body.innerHTML = '<div class="text-center text-muted" style="padding:30px;">⏳ 加载中...</div>';

      fetch('../../api/get_materials.php?course_id=' + courseId)
        .then(function(r) { return r.json(); })
        .then(function(data) {
          if (!data || data.length === 0) {
            body.innerHTML = '<div style="text-align:center;padding:50px 20px;">' +
              '<div style="font-size:3.5rem;margin-bottom:12px;opacity:0.4;">📂</div>' +
              '<p style="color:var(--gray-500);font-size:0.95rem;">该课程暂无资料</p>' +
              '<p style="color:var(--gray-400);font-size:0.8rem;margin-top:6px;">教师可以上传 PPT/讲义/代码包等资料</p>' +
            '</div>';
            return;
          }
          var html = '<div style="display:flex;flex-direction:column;gap:10px;">';
          for (var i = 0; i < data.length; i++) {
            var m = data[i];
            var ext = (m.file_type || '').toLowerCase();
            var sizeStr = formatFileSize(m.file_size);
            var icon = getFileIcon(ext);
            var iconColor = getFileColor(ext);
            html += '<div class="material-item" style="display:flex;align-items:center;gap:12px;padding:14px;background:var(--gray-50);border-radius:var(--radius);border:1px solid var(--gray-200);transition:all 0.2s;">' +
              '<div style="width:44px;height:44px;background:' + iconColor + ';border-radius:var(--radius);display:flex;align-items:center;justify-content:center;font-size:20px;color:white;flex-shrink:0;box-shadow:0 2px 8px rgba(0,0,0,0.1);">' + icon + '</div>' +
              '<div style="flex:1;min-width:0;">' +
                '<div style="font-weight:600;color:var(--dark);font-size:0.95rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + escapeHtml(m.title) + '</div>' +
                '<div style="font-size:0.72rem;color:var(--gray-500);margin-top:3px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;">' +
                  '<span style="background:var(--gray-200);padding:2px 8px;border-radius:4px;font-weight:600;">' + escapeHtml(ext.toUpperCase()) + '</span>' +
                  '<span>📦 ' + sizeStr + '</span>' +
                  '<span>⬇️ ' + (m.download_count || 0) + ' 次下载</span>' +
                '</div>' +
                (m.description ? '<div style="font-size:0.78rem;color:var(--gray-600);margin-top:6px;line-height:1.5;">' + escapeHtml(m.description) + '</div>' : '') +
              '</div>' +
              '<a href="../../api/download_material.php?id=' + m.id + '" download="' + escapeHtml(m.file_name || m.title) + '" class="material-download-btn" style="padding:8px 16px;background:linear-gradient(135deg,var(--primary),var(--primary-dark,#4f46e5));color:white;border-radius:var(--radius);font-size:0.82rem;text-decoration:none;flex-shrink:0;font-weight:600;display:inline-flex;align-items:center;gap:5px;box-shadow:0 2px 8px rgba(99,102,241,0.3);transition:all 0.2s;cursor:pointer;">⬇️ 下载</a>' +
            '</div>';
          }
          html += '</div>';
          body.innerHTML = html;

          // 绑定 hover 效果
          body.querySelectorAll('.material-item').forEach(function(it) {
            it.addEventListener('mouseenter', function() { this.style.background = '#f0f9ff'; this.style.borderColor = 'var(--primary)'; this.style.transform = 'translateX(2px)'; });
            it.addEventListener('mouseleave', function() { this.style.background = 'var(--gray-50)'; this.style.borderColor = 'var(--gray-200)'; this.style.transform = 'translateX(0)'; });
          });
          body.querySelectorAll('.material-download-btn').forEach(function(b) {
            b.addEventListener('mouseenter', function() { this.style.transform = 'translateY(-2px)'; this.style.boxShadow = '0 6px 16px rgba(99,102,241,0.4)'; });
            b.addEventListener('mouseleave', function() { this.style.transform = 'translateY(0)'; this.style.boxShadow = '0 2px 8px rgba(99,102,241,0.3)'; });
          });
        })
        .catch(function(err) {
          console.error('加载资料失败:', err);
          body.innerHTML = '<div style="text-align:center;padding:40px;color:var(--gray-500);">' +
            '<div style="font-size:2.5rem;margin-bottom:10px;opacity:0.4;">⚠️</div>' +
            '<p>加载失败，请重试</p>' +
          '</div>';
        });
    }

    function getFileIcon(ext) {
      var map = { pdf: '📄', doc: '📝', docx: '📝', ppt: '🎯', pptx: '🎯', xls: '📊', xlsx: '📊', zip: '📦', rar: '📦', '7z': '📦', mp4: '🎬', mp3: '🎵', png: '🖼️', jpg: '🖼️', jpeg: '🖼️', gif: '🖼️', txt: '📃', md: '📃' };
      return map[ext] || '📎';
    }

    function getFileColor(ext) {
      var map = {
        pdf: 'linear-gradient(135deg,#ef4444,#dc2626)',
        doc: 'linear-gradient(135deg,#3b82f6,#2563eb)', docx: 'linear-gradient(135deg,#3b82f6,#2563eb)',
        ppt: 'linear-gradient(135deg,#f97316,#ea580c)', pptx: 'linear-gradient(135deg,#f97316,#ea580c)',
        xls: 'linear-gradient(135deg,#10b981,#059669)', xlsx: 'linear-gradient(135deg,#10b981,#059669)',
        zip: 'linear-gradient(135deg,#8b5cf6,#7c3aed)', rar: 'linear-gradient(135deg,#8b5cf6,#7c3aed)', '7z': 'linear-gradient(135deg,#8b5cf6,#7c3aed)',
        mp4: 'linear-gradient(135deg,#ec4899,#db2777)',
        png: 'linear-gradient(135deg,#06b6d4,#0891b2)', jpg: 'linear-gradient(135deg,#06b6d4,#0891b2)', jpeg: 'linear-gradient(135deg,#06b6d4,#0891b2)',
        txt: 'linear-gradient(135deg,#64748b,#475569)'
      };
      return map[ext] || 'linear-gradient(135deg,#6366f1,#4f46e5)';
    }

    function closeMaterialsModal() {
      document.getElementById('materialsModal').classList.remove('show');
    }

    function formatFileSize(bytes) {
      if (!bytes) return '0 B';
      if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
      if (bytes >= 1024) return (bytes / 1024).toFixed(1) + ' KB';
      return bytes + ' B';
    }
  </script>
  <script src="../../js/app.js"></script>
</body>
</html>