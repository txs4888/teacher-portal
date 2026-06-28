<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>教师工作台 - 教师资料查询系统</title>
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
      background: radial-gradient(circle, rgba(139,92,246,0.4) 0%, transparent 60%);
      animation: heroGlow 8s ease-in-out infinite;
    }
    .hero-card::after {
      content: '';
      position: absolute;
      bottom: -50%; left: -10%;
      width: 50%; height: 200%;
      background: radial-gradient(circle, rgba(236,72,153,0.3) 0%, transparent 60%);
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
    .hero-content { position: relative; z-index: 1; display: flex; align-items: center; gap: 24px; }
    .hero-avatar {
      width: 90px; height: 90px;
      border-radius: 50%;
      background: var(--gradient-primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 38px;
      font-weight: 800;
      color: #fff;
      box-shadow: 0 8px 30px rgba(99,102,241,0.5);
      border: 3px solid rgba(255,255,255,0.2);
      flex-shrink: 0;
      overflow: hidden;
    }
    .hero-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .hero-info h1 {
      font-size: 1.75rem;
      font-weight: 800;
      margin-bottom: 6px;
      letter-spacing: -0.5px;
    }
    .hero-info h1 .gradient {
      background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #ec4899 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .hero-info p { font-size: 0.92rem; opacity: 0.85; margin-bottom: 12px; }
    .hero-tags { display: flex; gap: 8px; flex-wrap: wrap; }
    .hero-tag {
      background: rgba(255,255,255,0.12);
      backdrop-filter: blur(10px);
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.78rem;
      border: 1px solid rgba(255,255,255,0.15);
    }
    .hero-tag .star { color: #fbbf24; }

    .hero-stats {
      display: flex;
      gap: 28px;
      margin-top: 22px;
      padding-top: 22px;
      border-top: 1px solid rgba(255,255,255,0.15);
      position: relative;
      z-index: 1;
    }
    .hero-stats .item { text-align: center; }
    .hero-stats .item .num {
      font-size: 1.5rem;
      font-weight: 800;
      background: linear-gradient(135deg, #fbbf24, #ec4899);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .hero-stats .item .lbl { font-size: 0.75rem; opacity: 0.7; margin-top: 2px; }

    @media (max-width: 768px) {
      .hero-content { flex-direction: column; text-align: center; }
      .hero-stats { gap: 16px; flex-wrap: wrap; justify-content: center; }
    }

    .dashboard-grid {
      display: grid;
      grid-template-columns: 1.4fr 1fr;
      gap: 22px;
      margin-bottom: 22px;
    }
    @media (max-width: 1024px) { .dashboard-grid { grid-template-columns: 1fr; } }

    .activity-feed { max-height: 360px; overflow-y: auto; padding: 4px 4px 4px 0; }
    .activity-item {
      display: flex;
      gap: 12px;
      padding: 10px 14px;
      border-radius: var(--radius);
      margin-bottom: 4px;
      transition: all 0.2s;
    }
    .activity-item:hover { background: var(--bg-muted); }
    .activity-avatar {
      width: 36px; height: 36px;
      border-radius: 50%;
      background: var(--gradient-primary);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      font-weight: 700;
      flex-shrink: 0;
    }
    .activity-body { flex: 1; min-width: 0; }
    .activity-name { font-weight: 600; color: var(--text-primary); font-size: 0.9rem; }
    .activity-meta { font-size: 0.75rem; color: var(--text-tertiary); }
    .activity-time { font-size: 0.7rem; color: var(--text-tertiary); }

    .review-mini {
      padding: 12px 14px;
      background: var(--bg-subtle);
      border-radius: var(--radius);
      border: 1px solid var(--border);
      margin-bottom: 8px;
      transition: all 0.2s;
    }
    .review-mini:hover { background: var(--bg-muted); border-color: var(--primary-light); }
    .review-mini-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
    .review-mini-name { font-weight: 600; font-size: 0.88rem; }
    .review-mini-stars { color: #f59e0b; font-size: 0.8rem; }
    .review-mini-content { font-size: 0.82rem; color: var(--text-secondary); line-height: 1.5; }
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
            <p>教师资料查询系统 · 教师端</p>
          </div>
        </div>
        <div class="user-info">
          <div class="user-avatar"><?php echo mb_substr($_SESSION['real_name'], 0, 1); ?></div>
          <div class="user-details">
            <div class="name"><?php echo htmlspecialchars($_SESSION['real_name']); ?></div>
            <div class="role">👨‍🏫 教师</div>
          </div>
        </div>
      </div>
      <nav class="sidebar-nav">
        <div class="nav-section">
          <div class="nav-section-title">我的主页</div>
          <div class="nav-item active" data-page="dashboard"><span class="icon">📊</span> 控制台</div>
          <div class="nav-item" data-page="profile"><span class="icon">👤</span> 我的资料</div>
          <div class="nav-item" data-page="my-courses"><span class="icon">📚</span> 我的课程</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">学生</div>
          <div class="nav-item" data-page="students"><span class="icon">👥</span> 关注我的学生</div>
          <div class="nav-item" data-page="reviews"><span class="icon">💬</span> 学生评价</div>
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
            <div class="page-subtitle">个人数据与互动概览</div>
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
        <!-- 个人 Hero 卡片 -->
        <div class="hero-card fade-in-up">
          <div class="grid-bg"></div>
          <div class="hero-content">
            <div class="hero-avatar" id="heroAvatar"><?php echo mb_substr($_SESSION['real_name'], 0, 1); ?></div>
            <div class="hero-info">
              <h1>欢迎回来，<span class="gradient"><?php echo htmlspecialchars($_SESSION['real_name']); ?></span></h1>
              <p id="heroSubtitle">正在加载个人信息...</p>
              <div class="hero-tags" id="heroTags">
                <span class="hero-tag">👨‍🏫 教师账号</span>
              </div>
            </div>
          </div>
          <div class="hero-stats">
            <div class="item"><div class="num" data-stat="courses">0</div><div class="lbl">教授课程</div></div>
            <div class="item"><div class="num" data-stat="students">0</div><div class="lbl">关注学生</div></div>
            <div class="item"><div class="num" data-stat="capacity">0</div><div class="lbl">课程容量</div></div>
            <div class="item"><div class="num" data-stat="rating">-</div><div class="lbl">综合评分</div></div>
            <div class="item"><div class="num" data-stat="reviews">0</div><div class="lbl">学生评价</div></div>
          </div>
        </div>

        <!-- 统计卡片 -->
        <div class="stats-grid fade-in-up" id="statsGrid"></div>

        <div class="dashboard-grid">
          <div class="card fade-in-up">
            <div class="card-header">
              <h3>📚 我的课程</h3>
              <a href="my-courses.php" class="btn btn-sm btn-ghost">查看全部 →</a>
            </div>
            <div class="card-body">
              <div class="chart-wrap" style="height:200px;"><canvas id="chartMyCourses"></canvas></div>
              <div id="myCourses" style="margin-top:16px;">
                <div class="text-center text-muted" style="padding:20px;">加载中...</div>
              </div>
            </div>
          </div>
          <div class="card fade-in-up">
            <div class="card-header">
              <h3>⭐ 学生评价</h3>
              <a href="reviews.php" class="btn btn-sm btn-ghost">查看全部 →</a>
            </div>
            <div class="card-body compact">
              <div id="recentReviews">
                <div class="text-center text-muted" style="padding:30px;">加载中...</div>
              </div>
            </div>
          </div>
        </div>

        <div class="card fade-in-up">
          <div class="card-header">
            <h3>👥 关注我的学生</h3>
            <a href="students.php" class="btn btn-sm btn-ghost">查看全部 →</a>
          </div>
          <div class="card-body compact">
            <div class="activity-feed" id="myStudents">
              <div class="text-center text-muted" style="padding:30px;">加载中...</div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="../../js/app.js"></script>
  <script>
    let chartCourses;

    async function loadProfile() {
      const data = await fetchJson('api/get_my_profile.php');
      if (!data) return;
      // Hero 头像
      const avatar = document.getElementById('heroAvatar');
      if (data.photo) {
        avatar.innerHTML = '<img src="../../uploads/' + data.photo + '" onerror="this.parentElement.textContent=\'' + (data.name || '?').charAt(0) + '\'">';
      }
      // 副标题
      const sub = [];
      if (data.title) sub.push(data.title);
      if (data.department_name) sub.push(data.department_name);
      if (data.position) sub.push(data.position);
      document.getElementById('heroSubtitle').textContent = sub.join(' · ') || '教师账号';
      // 标签
      const tags = document.getElementById('heroTags');
      let tagHtml = '<span class="hero-tag">👨‍🏫 教师账号</span>';
      if (data.department_name) tagHtml += '<span class="hero-tag">🏛️ ' + escapeHtml(data.department_name) + '</span>';
      if (data.education) tagHtml += '<span class="hero-tag">🎓 ' + escapeHtml(data.education) + '</span>';
      if (data.office_location) tagHtml += '<span class="hero-tag">📍 ' + escapeHtml(data.office_location) + '</span>';
      if (data.email) tagHtml += '<span class="hero-tag">📧 ' + escapeHtml(data.email) + '</span>';
      tags.innerHTML = tagHtml;
    }

    async function loadStats() {
      const data = await fetchJson('api/get_teacher_stats.php');
      if (!data) return;
      // 同步到 Hero
      const setNum = (key, val) => {
        const el = document.querySelector('[data-stat="' + key + '"]');
        if (!el) return;
        if (key === 'rating') {
          if (val && val > 0) {
            el.innerHTML = '<span class="star">★</span> ' + val.toFixed(1);
            el.style.color = '#fbbf24';
          } else {
            el.textContent = '-';
          }
        } else {
          animateNumber(el, parseInt(val) || 0, 1000);
        }
      };
      setNum('courses', data.totalCourses);
      setNum('students', data.totalStudents);
      setNum('capacity', data.totalCapacity);
      setNum('rating', data.avgRating);
      setNum('reviews', data.totalReviews);

      const items = [
        { icon: 'blue', emoji: '📚', value: data.totalCourses, label: '教授课程' },
        { icon: 'green', emoji: '👥', value: data.totalStudents, label: '关注学生' },
        { icon: 'orange', emoji: '📖', value: data.totalCapacity, label: '总容量' },
        { icon: 'purple', emoji: '💬', value: data.totalReviews || 0, label: '收到评价' }
      ];
      document.getElementById('statsGrid').innerHTML = items.map((it, i) =>
        '<div class="stat-card fade-in-up" style="animation-delay:' + (i * 0.05) + 's">' +
          '<div class="stat-icon ' + it.icon + '">' + it.emoji + '</div>' +
          '<div class="stat-info"><h4>' + it.value + '</h4><p>' + it.label + '</p></div>' +
        '</div>'
      ).join('');
    }

    async function loadCourses() {
      const courses = await fetchJson('api/get_my_courses.php');
      const c = document.getElementById('myCourses');
      if (!courses || !courses.length) {
        c.innerHTML = '<div class="text-center text-muted" style="padding:20px;">暂无课程</div>';
        return;
      }
      // 课程选课率图表
      if (chartCourses) chartCourses.destroy();
      const colors = ['#6366f1', '#8b5cf6', '#ec4899', '#06b6d4', '#f59e0b', '#10b981', '#ef4444'];
      const c1 = getThemeColors();
      const ctx = document.getElementById('chartMyCourses').getContext('2d');
      chartCourses = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: courses.map(c => c.name.length > 8 ? c.name.substring(0, 8) + '..' : c.name),
          datasets: [
            {
              label: '已选',
              data: courses.map(c => c.current_count),
              backgroundColor: colors.slice(0, courses.length),
              borderRadius: 6,
              barThickness: 18
            },
            {
              label: '剩余',
              data: courses.map(c => Math.max(0, (c.capacity || 0) - c.current_count)),
              backgroundColor: c1.grid,
              borderRadius: 6,
              barThickness: 18
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          indexAxis: 'y',
          plugins: {
            legend: { position: 'top', labels: { color: c1.text, font: { size: 11 }, usePointStyle: true, pointStyle: 'circle' } }
          },
          scales: {
            x: { stacked: true, grid: { color: c1.grid }, ticks: { color: c1.text } },
            y: { stacked: true, grid: { display: false }, ticks: { color: c1.text, font: { size: 11 } } }
          }
        }
      });

      // 课程列表
      const weekdays = ['', '周一', '周二', '周三', '周四', '周五', '周六', '周日'];
      c.innerHTML = courses.slice(0, 4).map(cs =>
        '<div class="list-item">' +
          '<div class="list-avatar" style="background:var(--gradient-cyan);">📚</div>' +
          '<div style="flex:1;min-width:0;">' +
            '<div class="title">' + escapeHtml(cs.name) + ' <small style="color:var(--text-tertiary);font-weight:400;">' + escapeHtml(cs.code || '') + '</small></div>' +
            '<div class="meta">' +
              '<span>📍 ' + escapeHtml(cs.location || '待定') + '</span>' +
              '<span>👥 ' + cs.current_count + '/' + (cs.capacity || '不限') + '</span>' +
              '<span>📅 ' + (cs.weekday ? weekdays[cs.weekday] : '-') + '</span>' +
            '</div>' +
          '</div>' +
        '</div>'
      ).join('');
    }

    async function loadStudents() {
      const data = await fetchJson('api/get_my_students.php?limit=8');
      const list = (data && data.data) || data || [];
      const c = document.getElementById('myStudents');
      if (!list.length) {
        c.innerHTML = '<div class="text-center text-muted" style="padding:30px;">还没有学生关注</div>';
        return;
      }
      c.innerHTML = list.map(s => {
        const t = new Date(s.created_at);
        const time = (t.getMonth() + 1) + '-' + t.getDate() + ' ' + t.getHours() + ':' + String(t.getMinutes()).padStart(2,'0');
        return '<div class="activity-item">' +
          '<div class="activity-avatar">' + (s.real_name || '?').charAt(0) + '</div>' +
          '<div class="activity-body">' +
            '<div class="activity-name">' + escapeHtml(s.real_name) + '</div>' +
            '<div class="activity-meta">📧 ' + escapeHtml(s.email || '-') + '</div>' +
          '</div>' +
          '<div class="activity-time">' + time + '</div>' +
        '</div>';
      }).join('');
    }

    async function loadReviews() {
      const data = await fetchJson('api/get_my_reviews.php?limit=4');
      const list = (data && data.data) || data || [];
      const c = document.getElementById('recentReviews');
      if (!list.length) {
        c.innerHTML = '<div class="text-center text-muted" style="padding:30px;">还没有收到评价</div>';
        return;
      }
      c.innerHTML = list.map(r => {
        const stars = '★'.repeat(r.rating) + '☆'.repeat(5 - r.rating);
        return '<div class="review-mini">' +
          '<div class="review-mini-head">' +
            '<div class="review-mini-name">' + escapeHtml(r.student_name) + '</div>' +
            '<div class="review-mini-stars">' + stars + '</div>' +
          '</div>' +
          '<div class="review-mini-content">' + escapeHtml(r.content) + '</div>' +
        '</div>';
      }).join('');
    }

    function getThemeColors() {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      return {
        text: isDark ? '#cbd5e1' : '#475569',
        grid: isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)'
      };
    }

    document.addEventListener('DOMContentLoaded', function() {
      loadProfile();
      loadStats();
      loadCourses();
      loadStudents();
      loadReviews();
    });
  </script>
</body>
</html>
