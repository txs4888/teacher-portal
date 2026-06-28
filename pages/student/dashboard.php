<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>学生工作台 - 教师资料查询系统</title>
  <link rel="stylesheet" href="../../css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    .hero-card {
      background: var(--gradient-hero);
      border-radius: var(--radius-xl);
      padding: 32px 28px;
      color: #fff;
      position: relative;
      overflow: hidden;
      box-shadow: var(--shadow-xl);
      margin-bottom: 24px;
    }
    .hero-card::before {
      content: '';
      position: absolute;
      top: -50%; right: -20%;
      width: 60%; height: 200%;
      background: radial-gradient(circle, rgba(236,72,153,0.4) 0%, transparent 60%);
      animation: heroGlow 8s ease-in-out infinite;
    }
    .hero-card::after {
      content: '';
      position: absolute;
      bottom: -50%; left: -10%;
      width: 50%; height: 200%;
      background: radial-gradient(circle, rgba(99,102,241,0.3) 0%, transparent 60%);
      animation: heroGlow 10s ease-in-out infinite reverse;
    }
    @keyframes heroGlow {
      0%, 100% { transform: translate(0, 0); }
      50% { transform: translate(20px, -20px); }
    }
    .hero-card .grid-bg {
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
      background-size: 32px 32px;
      mask-image: radial-gradient(ellipse at center, black 30%, transparent 80%);
      -webkit-mask-image: radial-gradient(ellipse at center, black 30%, transparent 80%);
      pointer-events: none;
    }
    .hero-content { position: relative; z-index: 1; }
    .hero-greeting {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(255,255,255,0.12);
      backdrop-filter: blur(10px);
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      margin-bottom: 12px;
      border: 1px solid rgba(255,255,255,0.15);
    }
    .hero-card h1 {
      font-size: 1.85rem;
      font-weight: 800;
      margin-bottom: 8px;
      letter-spacing: -0.5px;
    }
    .hero-card h1 .gradient {
      background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #ec4899 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .hero-card .hero-sub { font-size: 0.95rem; opacity: 0.85; margin-bottom: 18px; }
    .hero-card .quick-grid {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .hero-card .quick-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 9px 16px;
      background: rgba(255,255,255,0.12);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: var(--radius);
      color: #fff;
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 500;
      transition: all 0.2s;
    }
    .hero-card .quick-btn:hover {
      background: rgba(255,255,255,0.2);
      transform: translateY(-2px);
    }

    .hero-stats {
      display: flex;
      gap: 24px;
      margin-top: 22px;
      padding-top: 22px;
      border-top: 1px solid rgba(255,255,255,0.15);
      position: relative;
      z-index: 1;
    }
    .hero-stats .item .num {
      font-size: 1.5rem;
      font-weight: 800;
      background: linear-gradient(135deg, #fbbf24, #ec4899);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .hero-stats .item .lbl { font-size: 0.75rem; opacity: 0.7; margin-top: 2px; }

    .dashboard-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 14px;
      margin-bottom: 14px;
    }
    @media (min-width: 1280px) {
      .dashboard-grid { grid-template-columns: 1fr 1fr; }
    }

    /* 参考管理端：双列卡片布局 */
    .card-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-bottom: 14px;
    }
    @media (max-width: 1024px) { .card-grid-2 { grid-template-columns: 1fr; } }

    /* 关注度 TOP 5 - 紧凑列表样式（参考管理端） */
    .ranking-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 8px 12px;
      border-radius: var(--radius);
      transition: all 0.2s;
    }
    .ranking-item:hover { background: var(--bg-muted); transform: translateX(4px); }
    .ranking-num {
      width: 26px; height: 26px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 0.78rem;
      color: #fff;
      flex-shrink: 0;
    }
    .ranking-num.gold { background: linear-gradient(135deg, #fbbf24, #f59e0b); box-shadow: 0 4px 12px rgba(245,158,11,0.4); }
    .ranking-num.silver { background: linear-gradient(135deg, #cbd5e1, #94a3b8); }
    .ranking-num.bronze { background: linear-gradient(135deg, #fdba74, #ea580c); }
    .ranking-num.normal { background: var(--bg-muted); color: var(--text-secondary); }
    .ranking-info { flex: 1; min-width: 0; }
    .ranking-name { font-weight: 600; color: var(--text-primary); font-size: 0.88rem; margin-bottom: 1px; }
    .ranking-meta { font-size: 0.72rem; color: var(--text-tertiary); }
    .ranking-value {
      font-weight: 700;
      color: var(--primary);
      font-variant-numeric: tabular-nums;
      font-size: 0.9rem;
    }

    .course-progress {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 16px;
      border-radius: var(--radius);
      background: var(--bg-subtle);
      border: 1px solid var(--border);
      margin-bottom: 8px;
      transition: all 0.2s;
    }
    .course-progress:hover { border-color: var(--primary-light); background: var(--bg-elevated); }
    .course-progress .name { font-weight: 600; color: var(--text-primary); flex: 1; font-size: 0.9rem; }
    .course-progress .progress-bar {
      width: 100px;
      height: 6px;
      background: var(--bg-muted);
      border-radius: 3px;
      overflow: hidden;
    }
    .course-progress .progress-fill {
      height: 100%;
      background: var(--gradient-primary);
      border-radius: 3px;
      transition: width 0.6s var(--ease-out);
    }
    .course-progress .pct {
      font-weight: 700;
      color: var(--primary);
      font-variant-numeric: tabular-nums;
      font-size: 0.85rem;
      min-width: 36px;
      text-align: right;
    }

    .fav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 14px;
      border-radius: var(--radius);
      transition: all 0.2s;
      cursor: pointer;
    }
    .fav-item:hover { background: var(--bg-muted); transform: translateX(4px); }
    .fav-avatar {
      width: 40px; height: 40px;
      border-radius: 50%;
      background: var(--gradient-primary);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      font-weight: 700;
      flex-shrink: 0;
      overflow: hidden;
    }
    .fav-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .fav-info { flex: 1; min-width: 0; }
    .fav-name { font-weight: 600; color: var(--text-primary); font-size: 0.92rem; }
    .fav-meta { font-size: 0.75rem; color: var(--text-tertiary); }
  </style>
</head>
<body>
  <div class="dashboard-wrapper">
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <div class="logo-area">
          <div class="logo-icon">
            <img src="../../images/logo.png" alt="logo" onerror="this.outerHTML='<div class=\'logo-placeholder\'>🎓</div>'">
          </div>
          <div class="logo-text">
            <h2>吉林师范大学</h2>
            <p>教师资料查询系统 · 学生端</p>
          </div>
        </div>
        <div class="user-info">
          <div class="user-avatar"><?php echo mb_substr($_SESSION['real_name'], 0, 1); ?></div>
          <div class="user-details">
            <div class="name"><?php echo htmlspecialchars($_SESSION['real_name']); ?></div>
            <div class="role">🎓 学生</div>
          </div>
        </div>
      </div>
      <nav class="sidebar-nav">
        <div class="nav-section">
          <div class="nav-section-title">首页</div>
          <div class="nav-item active" data-page="dashboard"><span class="icon">📊</span> 控制台</div>
          <div class="nav-item" data-page="teachers"><span class="icon">👨‍🏫</span> 浏览教师</div>
          <div class="nav-item" data-page="search"><span class="icon">🔍</span> 搜索教师</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">我的</div>
          <div class="nav-item" data-page="favorites"><span class="icon">⭐</span> 我的关注</div>
          <div class="nav-item" data-page="schedule"><span class="icon">📅</span> 课程表</div>
          <div class="nav-item" data-page="my-reviews"><span class="icon">💬</span> 我的评价</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">其他</div>
          <div class="nav-item" onclick="window.open('../common/campus_map.php','_blank')"><span class="icon">🗺️</span> 校园地图</div>
          <div class="nav-item" onclick="location.href='../common/logout.php'"><span class="icon">🚪</span> 退出系统</div>
        </div>
      </nav>
      <div class="sidebar-footer">
        <button class="logout-btn" onclick="location.href='../common/logout.php'">
          <span class="icon">🚪</span> 退出系统
        </button>
      </div>
    </aside>

    <main class="main-content">
      <header class="topbar">
        <button class="toggle-sidebar" aria-label="菜单">☰</button>
        <div class="page-title-wrap">
          <div class="page-title-icon">📊</div>
          <div>
            <div class="page-title">控制台</div>
            <div class="page-subtitle">学习导航 · 个性化推荐</div>
          </div>
        </div>
        <div class="topbar-actions">
          <button class="quick-btn" title="搜索" onclick="document.getElementById('globalSearch')?.focus()">🔍</button>
          <button class="quick-btn" title="刷新" onclick="location.reload()">↻</button>
          <div class="user-dropdown">
            <div class="avatar"><?php echo mb_substr($_SESSION['real_name'], 0, 1); ?></div>
            <span><?php echo htmlspecialchars($_SESSION['real_name']); ?></span>
          </div>
        </div>
      </header>

      <div class="content-area">
        <div class="hero-card fade-in-up">
          <div class="grid-bg"></div>
          <div class="hero-content">
            <div class="hero-greeting">📚 学习模式</div>
            <h1>欢迎回来，<span class="gradient"><?php echo htmlspecialchars($_SESSION['real_name']); ?></span></h1>
            <p class="hero-sub">发现优质教师 · 制定学习计划 · 关注你感兴趣的方向</p>
            <div class="quick-grid">
              <a href="teachers.php" class="quick-btn">👨‍🏫 浏览教师</a>
              <a href="search.php" class="quick-btn">🔍 搜索</a>
              <a href="favorites.php" class="quick-btn">⭐ 我的关注</a>
              <a href="schedule.php" class="quick-btn">📅 课程表</a>
            </div>
            <div class="hero-stats">
              <div class="item"><div class="num" data-stat="teachers">0</div><div class="lbl">全校教师</div></div>
              <div class="item"><div class="num" data-stat="courses">0</div><div class="lbl">可选课程</div></div>
              <div class="item"><div class="num" data-stat="favorites">0</div><div class="lbl">我的关注</div></div>
              <div class="item"><div class="num" data-stat="reviews">0</div><div class="lbl">我的评价</div></div>
            </div>
          </div>
        </div>

        <div class="stats-grid fade-in-up" id="statsGrid"></div>

        <div class="card-grid-2">
          <div class="card fade-in-up">
            <div class="card-header">
              <h3>⭐ 我的关注</h3>
              <a href="favorites.php" class="btn btn-sm btn-ghost">管理关注 →</a>
            </div>
            <div class="card-body compact">
              <div id="myFavorites">
                <div class="text-center text-muted" style="padding:30px;">加载中...</div>
              </div>
            </div>
          </div>
          <div class="card fade-in-up">
            <div class="card-header">
              <h3>🏆 关注度 TOP 5 教师</h3>
              <a href="teachers.php" class="btn btn-sm btn-ghost">查看全部 →</a>
            </div>
            <div class="card-body compact">
              <div id="topTeachersBelow">
                <div class="text-center text-muted" style="padding:30px;">加载中...</div>
              </div>
            </div>
          </div>
        </div>

        <div class="card fade-in-up">
          <div class="card-header">
            <h3>🌟 推荐教师</h3>
            <a href="teachers.php" class="btn btn-sm btn-ghost">查看全部 →</a>
          </div>
          <div class="card-body">
            <div id="featuredTeachers">
              <div class="text-center text-muted" style="padding:30px;">加载中...</div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="../../js/app.js"></script>
  <script>
    let chartDept;

    function getThemeColors() {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      return {
        text: isDark ? '#cbd5e1' : '#475569',
        grid: isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)'
      };
    }

    async function loadStats() {
      const data = await fetchJson('../../api/get_student_stats.php');
      if (!data) return;
      // Hero
      ['teachers', 'courses', 'favorites', 'reviews'].forEach(k => {
        const el = document.querySelector('[data-stat="' + k + '"]');
        if (el) animateNumber(el, parseInt(data[k === 'teachers' ? 'totalTeachers' : k === 'courses' ? 'totalCourses' : k === 'favorites' ? 'myFavorites' : 'myReviews']) || 0, 1000);
      });
      // 卡片
      const items = [
        { icon: 'blue', emoji: '👨‍🏫', value: data.totalTeachers, label: '全校教师' },
        { icon: 'green', emoji: '⭐', value: data.myFavorites, label: '我的关注' },
        { icon: 'orange', emoji: '📚', value: data.totalCourses, label: '可选课程' },
        { icon: 'pink', emoji: '💬', value: data.myReviews || 0, label: '我的评价' }
      ];
      document.getElementById('statsGrid').innerHTML = items.map((it, i) =>
        '<div class="stat-card fade-in-up" style="animation-delay:' + (i * 0.05) + 's">' +
          '<div class="stat-icon ' + it.icon + '">' + it.emoji + '</div>' +
          '<div class="stat-info"><h4>' + it.value + '</h4><p>' + it.label + '</p></div>' +
        '</div>'
      ).join('');
    }

    async function loadFeatured() {
      const data = await fetchJson('../../api/get_teachers.php?limit=4');
      const c = document.getElementById('featuredTeachers');
      if (!data || !data.length) {
        c.innerHTML = '<div class="text-center text-muted" style="padding:30px;">暂无推荐</div>';
        return;
      }
      c.innerHTML = '<div class="teacher-grid">' + data.map(t => {
        const avatar = t.photo
          ? '<img src="../../uploads/' + t.photo + '" onerror="this.parentElement.innerHTML=\'👨‍🏫\'">'
          : '👨‍🏫';
        let tags = '';
        if (t.research_area) {
          t.research_area.split(',').slice(0, 3).forEach(a => {
            if (a.trim()) tags += '<span class="tag">' + escapeHtml(a.trim()) + '</span>';
          });
        }
        return '<div class="teacher-card">' +
          '<div class="card-header">' +
            '<div class="teacher-avatar">' + avatar + '</div>' +
            '<div class="teacher-name">' + escapeHtml(t.name) + '</div>' +
            '<div class="teacher-title">' + escapeHtml(t.title || '') + '</div>' +
          '</div>' +
          '<div class="card-body">' +
            '<div class="info-row"><span class="icon">🏛️</span><span class="label">院系</span><span class="value">' + escapeHtml(t.department_name || '-') + '</span></div>' +
            '<div class="info-row"><span class="icon">📍</span><span class="label">办公室</span><span class="value">' + escapeHtml(t.office_location || '-') + '</span></div>' +
            '<div class="research-area">' + tags + '</div>' +
          '</div>' +
          '<div class="card-footer">' +
            '<button class="btn btn-sm btn-outline" onclick="viewDetail(' + t.id + ')">📋 详情</button>' +
            '<a class="btn btn-sm btn-outline" href="../teacher/profile_page.php?id=' + t.id + '" target="_blank">🌐 主页</a>' +
            '<button class="btn btn-sm ' + (t.is_favorited ? 'btn-warning' : 'btn-primary') + '" onclick="toggleFav(' + t.id + ', this)">' + (t.is_favorited ? '⭐ 已关注' : '☆ 关注') + '</button>' +
          '</div>' +
        '</div>';
      }).join('') + '</div>';
    }

    async function loadFavorites() {
      const data = await fetchJson('../../api/get_my_favorites.php');
      const list = (data && data.data) || data || [];
      const c = document.getElementById('myFavorites');
      if (!list.length) {
        c.innerHTML = '<div class="text-center text-muted" style="padding:30px;">还没有关注任何老师<br><a href="teachers.php" style="color:var(--primary);">去浏览 →</a></div>';
        return;
      }
      c.innerHTML = list.slice(0, 6).map(t => {
        const avatar = t.photo
          ? '<img src="../../uploads/' + t.photo + '" onerror="this.parentElement.textContent=\'' + (t.name || '?').charAt(0) + '\'">'
          : (t.name || '?').charAt(0);
        return '<div class="fav-item" onclick="viewDetail(' + t.id + ')">' +
          '<div class="fav-avatar">' + avatar + '</div>' +
          '<div class="fav-info">' +
            '<div class="fav-name">' + escapeHtml(t.name) + '</div>' +
            '<div class="fav-meta">' + escapeHtml(t.title || '') + ' · ' + escapeHtml(t.department_name || '') + '</div>' +
          '</div>' +
          '<span style="color:var(--text-tertiary);">→</span>' +
        '</div>';
      }).join('');
    }

    async function loadTop() {
      const data = await fetchJson('../../api/get_top_teachers.php?limit=5');
      const list = (data && data.data) || data || [];
      const rankClass = ['gold','silver','bronze'];
      // 参考管理端：紧凑 ranking-item 列表
      const renderList = (container, items) => {
        if (!items.length) {
          container.innerHTML = '<div class="text-center text-muted" style="padding:30px;">暂无数据</div>';
          return;
        }
        container.innerHTML = items.map((t, i) =>
          '<div class="ranking-item">' +
            '<div class="ranking-num ' + (rankClass[i] || 'normal') + '">' + (i + 1) + '</div>' +
            '<div class="ranking-info">' +
              '<div class="ranking-name">' + escapeHtml(t.name) + '</div>' +
              '<div class="ranking-meta">' + escapeHtml(t.title || '') + ' · ' + escapeHtml(t.department_name || '') + '</div>' +
            '</div>' +
            '<div class="ranking-value">' + (t.fav_count || 0) + ' ⭐</div>' +
          '</div>'
        ).join('');
      };
      renderList(document.getElementById('topTeachersBelow'), list);
    }

    async function loadChart() {
      // 院系分布板块已删除，此函数保留为兑底避免错示调用
      return;
    }

    async function toggleFav(id, btn) {
      const res = await api('api/toggle_favorite.php?teacher_id=' + id, { method: 'POST' });
      if (res.success) {
        toast.success(res.message);
        loadFeatured();
        loadFavorites();
        loadStats();
      } else toast.error(res.message);
    }

    function viewDetail(id) {
      location.href = 'teachers.php#teacher-' + id;
    }

    document.addEventListener('DOMContentLoaded', function() {
      loadStats();
      loadFeatured();
      loadFavorites();
      loadTop();
      loadChart();
    });
  </script>
</body>
</html>
