<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>管理员控制台 - 吉林师范大学教师资料查询系统</title>
  <link rel="stylesheet" href="../../css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    .hero-grid {
      display: grid;
      grid-template-columns: 1.4fr 1fr;
      gap: 22px;
      margin-bottom: 24px;
    }
    @media (max-width: 1024px) { .hero-grid { grid-template-columns: 1fr; } }

    .hero-card {
      background: var(--gradient-hero);
      border-radius: var(--radius-xl);
      padding: 32px 28px;
      color: #fff;
      position: relative;
      overflow: hidden;
      box-shadow: var(--shadow-xl);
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
      font-size: 1.75rem;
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
    .hero-card .hero-sub { font-size: 0.95rem; opacity: 0.85; margin-bottom: 16px; }
    .hero-card .hero-time {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 0.85rem;
      opacity: 0.7;
    }
    .hero-card .hero-time .live-dot {
      width: 8px; height: 8px;
      border-radius: 50%;
      background: #10b981;
      box-shadow: 0 0 0 0 rgba(16,185,129,0.7);
      animation: livePulse 2s ease-in-out infinite;
    }
    @keyframes livePulse {
      0%, 100% { box-shadow: 0 0 0 0 rgba(16,185,129,0.7); }
      50% { box-shadow: 0 0 0 6px rgba(16,185,129,0); }
    }

    .quick-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
      margin-top: 22px;
    }
    .quick-btn {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 11px 14px;
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: var(--radius);
      color: #fff;
      text-decoration: none;
      transition: all 0.25s var(--ease-out);
      font-size: 0.88rem;
      font-weight: 500;
    }
    .quick-btn:hover {
      background: rgba(255,255,255,0.2);
      transform: translateY(-2px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }
    .quick-btn .qicon {
      width: 32px; height: 32px;
      border-radius: var(--radius-sm);
      background: rgba(255,255,255,0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
    }

    .clock-card {
      background: var(--bg-elevated);
      border-radius: var(--radius-xl);
      padding: 24px;
      box-shadow: var(--shadow-md);
      border: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    .clock-card::before {
      content: '';
      position: absolute;
      top: -30%; right: -30%;
      width: 80%; height: 80%;
      background: var(--gradient-primary);
      filter: blur(80px);
      opacity: 0.12;
      pointer-events: none;
    }
    .clock-time {
      font-size: 2.6rem;
      font-weight: 800;
      font-variant-numeric: tabular-nums;
      color: var(--text-primary);
      letter-spacing: -1px;
      position: relative;
      z-index: 1;
    }
    .clock-date {
      font-size: 0.85rem;
      color: var(--text-tertiary);
      margin-top: 4px;
      position: relative;
      z-index: 1;
    }
    .clock-progress {
      width: 100%;
      height: 6px;
      background: var(--bg-muted);
      border-radius: 3px;
      margin-top: 16px;
      overflow: hidden;
      position: relative;
      z-index: 1;
    }
    .clock-progress-bar {
      height: 100%;
      background: var(--gradient-primary);
      border-radius: 3px;
      transition: width 0.6s var(--ease-out);
    }
    .clock-progress-label {
      display: flex;
      justify-content: space-between;
      font-size: 0.7rem;
      color: var(--text-tertiary);
      margin-top: 6px;
      position: relative;
      z-index: 1;
    }

    .dashboard-grid {
      display: grid;
      grid-template-columns: 1.5fr 1fr;
      gap: 22px;
      margin-bottom: 22px;
    }
    @media (max-width: 1024px) { .dashboard-grid { grid-template-columns: 1fr; } }

    .card-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 22px;
      margin-bottom: 22px;
    }
    @media (max-width: 1024px) { .card-grid-2 { grid-template-columns: 1fr; } }

    .ranking-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 14px;
      border-radius: var(--radius);
      transition: all 0.2s;
      cursor: pointer;
    }
    .ranking-item:hover { background: var(--bg-muted); transform: translateX(4px); }
    .ranking-num {
      width: 28px; height: 28px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 0.8rem;
      color: #fff;
      flex-shrink: 0;
    }
    .ranking-num.gold { background: linear-gradient(135deg, #fbbf24, #f59e0b); box-shadow: 0 4px 12px rgba(245,158,11,0.4); }
    .ranking-num.silver { background: linear-gradient(135deg, #cbd5e1, #94a3b8); }
    .ranking-num.bronze { background: linear-gradient(135deg, #fdba74, #ea580c); }
    .ranking-num.normal { background: var(--bg-muted); color: var(--text-secondary); }
    .ranking-info { flex: 1; min-width: 0; }
    .ranking-name { font-weight: 600; color: var(--text-primary); font-size: 0.9rem; margin-bottom: 2px; }
    .ranking-meta { font-size: 0.75rem; color: var(--text-tertiary); }
    .ranking-value {
      font-weight: 700;
      color: var(--primary);
      font-variant-numeric: tabular-nums;
    }

    .activity-feed { max-height: 360px; overflow-y: auto; padding: 4px 4px 4px 0; }
    .activity-item {
      display: flex;
      gap: 12px;
      padding: 10px 14px;
      border-radius: var(--radius);
      margin-bottom: 4px;
      position: relative;
      transition: all 0.2s;
    }
    .activity-item:hover { background: var(--bg-muted); }
    .activity-item::before {
      content: '';
      position: absolute;
      left: 26px; top: 32px; bottom: -4px;
      width: 2px;
      background: var(--border);
    }
    .activity-item:last-child::before { display: none; }
    .activity-icon {
      width: 28px; height: 28px;
      border-radius: 50%;
      background: var(--primary-50);
      color: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      flex-shrink: 0;
      position: relative;
      z-index: 1;
      border: 2px solid var(--bg-elevated);
    }
    .activity-icon.success { background: var(--success-light); color: var(--success); }
    .activity-icon.warning { background: var(--warning-light); color: var(--warning); }
    .activity-icon.danger { background: var(--danger-light); color: var(--danger); }
    .activity-icon.info { background: var(--info-light); color: var(--info); }
    .activity-body { flex: 1; min-width: 0; }
    .activity-text { color: var(--text-secondary); font-size: 0.85rem; line-height: 1.5; }
    .activity-text b { color: var(--text-primary); font-weight: 600; }
    .activity-time { font-size: 0.72rem; color: var(--text-tertiary); margin-top: 2px; }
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
            <p>教师资料查询系统 · 管理端</p>
          </div>
        </div>
        <div class="user-info">
          <div class="user-avatar"><?php echo mb_substr($_SESSION['real_name'], 0, 1); ?></div>
          <div class="user-details">
            <div class="name"><?php echo htmlspecialchars($_SESSION['real_name']); ?></div>
            <div class="role">🛡️ 系统管理员</div>
          </div>
        </div>
      </div>
      <nav class="sidebar-nav">
        <div class="nav-section">
          <div class="nav-section-title">数据中心</div>
          <div class="nav-item active" data-page="dashboard"><span class="icon">📊</span> 控制台</div>
          <div class="nav-item" data-page="teachers"><span class="icon">👨‍🏫</span> 教师管理</div>
          <div class="nav-item" data-page="courses"><span class="icon">📚</span> 课程管理</div>
          <div class="nav-item" data-page="departments"><span class="icon">🏛️</span> 院系管理</div>
          <div class="nav-item" data-page="users"><span class="icon">👥</span> 用户管理</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">运营</div>
          <div class="nav-item" data-page="announcements"><span class="icon">📢</span> 公告管理</div>
          <div class="nav-item" data-page="logs"><span class="icon">📋</span> 操作日志</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">其他</div>
          <div class="nav-item" onclick="window.open('../common/campus_map.php','_blank')"><span class="icon">🗺️</span> 校园地图</div>
          <div class="nav-item" onclick="location.href='../../index.html'"><span class="icon">🚪</span> 退出系统</div>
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
            <div class="page-subtitle">系统数据全景监控</div>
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
        <!-- Hero 横幅 -->
        <div class="hero-grid fade-in-up">
          <div class="hero-card">
            <div class="grid-bg"></div>
            <div class="hero-content">
              <div class="hero-greeting">⚡ 系统运行中</div>
              <h1>欢迎回来，<span class="gradient"><?php echo htmlspecialchars($_SESSION['real_name']); ?></span></h1>
              <p class="hero-sub">吉林师范大学 · 教师资料管理系统 · 数据全景监控</p>
              <div class="hero-time">
                <span class="live-dot"></span>
                <span id="currentTime">加载中...</span>
              </div>
              <div class="quick-grid">
                <a href="teachers.php" class="quick-btn"><span class="qicon">👨‍🏫</span> 教师管理</a>
                <a href="courses.php" class="quick-btn"><span class="qicon">📚</span> 课程管理</a>
                <a href="departments.php" class="quick-btn"><span class="qicon">🏛️</span> 院系管理</a>
                <a href="users.php" class="quick-btn"><span class="qicon">👥</span> 用户管理</a>
              </div>
            </div>
          </div>
          <div class="clock-card">
            <div class="clock-time" id="clockTime">--:--:--</div>
            <div class="clock-date" id="clockDate">--</div>
            <div class="clock-progress"><div class="clock-progress-bar" id="clockBar" style="width:0%"></div></div>
            <div class="clock-progress-label">
              <span>今日进度</span>
              <span id="clockPercent">0%</span>
            </div>
          </div>
        </div>

        <!-- 统计卡片 -->
        <div class="stats-grid fade-in-up" id="statsGrid"></div>

        <!-- 图表区 -->
        <div class="card-grid-2">
          <div class="card fade-in-up">
            <div class="card-header">
              <h3>📈 教师职称分布</h3>
              <span class="text-muted" style="font-size:0.75rem;">实时统计</span>
            </div>
            <div class="card-body">
              <div class="chart-wrap"><canvas id="chartTitle"></canvas></div>
            </div>
          </div>
          <div class="card fade-in-up">
            <div class="card-header">
              <h3>🏛️ 院系教师数 TOP 6</h3>
            </div>
            <div class="card-body">
              <div class="chart-wrap"><canvas id="chartDept"></canvas></div>
            </div>
          </div>
        </div>

        <div class="card-grid-2">
          <div class="card fade-in-up">
            <div class="card-header">
              <h3>📚 课程按周分布</h3>
            </div>
            <div class="card-body">
              <div class="chart-wrap"><canvas id="chartWeekday"></canvas></div>
            </div>
          </div>
          <div class="card fade-in-up">
            <div class="card-header">
              <h3>🏆 关注度 TOP 5 教师</h3>
              <a href="teachers.php" class="btn btn-sm btn-ghost">查看全部 →</a>
            </div>
            <div class="card-body compact">
              <div id="topTeachers">
                <div class="text-center text-muted" style="padding:30px;">加载中...</div>
              </div>
            </div>
          </div>
        </div>

        <div class="dashboard-grid">
          <div class="card fade-in-up">
            <div class="card-header">
              <h3>📋 最新操作日志</h3>
              <a href="logs.php" class="btn btn-sm btn-ghost">查看全部 →</a>
            </div>
            <div class="card-body">
              <div class="activity-feed" id="activityFeed">
                <div class="text-center text-muted" style="padding:30px;">加载中...</div>
              </div>
            </div>
          </div>
          <div class="card fade-in-up">
            <div class="card-header">
              <h3>📚 最新课程</h3>
            </div>
            <div class="card-body compact">
              <div id="latestCourses">
                <div class="text-center text-muted" style="padding:30px;">加载中...</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="../../js/app.js"></script>
  <script>
    // ============================================================
    // 实时时钟
    // ============================================================
    function tickClock() {
      const now = new Date();
      const pad = n => String(n).padStart(2, '0');
      const time = pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());
      document.getElementById('clockTime').textContent = time;
      const weekdays = ['日','一','二','三','四','五','六'];
      document.getElementById('clockDate').textContent =
        now.getFullYear() + '年' + (now.getMonth() + 1) + '月' + now.getDate() + '日 · 周' + weekdays[now.getDay()];
      const seconds = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
      const pct = (seconds / 86400 * 100).toFixed(1);
      document.getElementById('clockBar').style.width = pct + '%';
      document.getElementById('clockPercent').textContent = pct + '%';
    }
    tickClock();
    setInterval(tickClock, 1000);

    // ============================================================
    // 加载统计数据
    // ============================================================
    let chartTitle, chartDept, chartWeekday;

    async function loadStats() {
      const data = await fetchJson('../../api/get_stats.php');
      if (!data) return;
      const items = [
        { icon: 'blue', emoji: '👨‍🏫', value: data.totalTeachers, label: '教师总数', trend: '+2.3%', up: true },
        { icon: 'green', emoji: '📚', value: data.totalCourses, label: '课程总数', trend: '+1.2%', up: true },
        { icon: 'orange', emoji: '🏛️', value: data.totalDepartments, label: '院系数', trend: '0%', up: true },
        { icon: 'purple', emoji: '👥', value: data.totalStudents, label: '学生总数', trend: '+5.4%', up: true },
        { icon: 'cyan', emoji: '⭐', value: data.totalFavorites || 0, label: '关注总数', trend: '+8.1%', up: true },
        { icon: 'pink', emoji: '💬', value: data.totalReviews || 0, label: '评价数', trend: '+3.2%', up: true }
      ];
      document.getElementById('statsGrid').innerHTML = items.map((it, i) =>
        '<div class="stat-card fade-in-up" style="animation-delay:' + (i * 0.05) + 's">' +
          '<div class="stat-icon ' + it.icon + '">' + it.emoji + '</div>' +
          '<div class="stat-info">' +
            '<h4 data-num>' + it.value + '</h4>' +
            '<p>' + it.label + '</p>' +
          '</div>' +
          '<span class="stat-trend ' + (it.up ? 'up' : 'down') + '">' + (it.up ? '↑ ' : '↓ ') + it.trend + '</span>' +
        '</div>'
      ).join('');
      // 数字动画
      document.querySelectorAll('[data-num]').forEach(el => {
        animateNumber(el, parseInt(el.textContent.replace(/,/g, '')) || 0, 1000);
      });
    }

    // ============================================================
    // 图表
    // ============================================================
    function getThemeColors() {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      return {
        text: isDark ? '#cbd5e1' : '#475569',
        grid: isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)',
        bg: isDark ? '#131325' : '#ffffff'
      };
    }

    async function loadCharts() {
      const data = await fetchJson('../../api/get_dashboard_charts.php');
      if (!data) return;
      const c = getThemeColors();

      // 职称饼图
      if (data.titleDist) {
        if (chartTitle) chartTitle.destroy();
        const ctx1 = document.getElementById('chartTitle').getContext('2d');
        chartTitle = new Chart(ctx1, {
          type: 'doughnut',
          data: {
            labels: data.titleDist.map(x => x.title),
            datasets: [{
              data: data.titleDist.map(x => x.count),
              backgroundColor: ['#6366f1', '#8b5cf6', '#ec4899', '#06b6d4', '#f59e0b', '#10b981'],
              borderWidth: 0,
              hoverOffset: 8
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
              legend: { position: 'right', labels: { color: c.text, font: { size: 12 }, padding: 12, usePointStyle: true, pointStyle: 'circle' } }
            }
          }
        });
      }

      // 院系柱状图
      if (data.deptDist) {
        if (chartDept) chartDept.destroy();
        const ctx2 = document.getElementById('chartDept').getContext('2d');
        chartDept = new Chart(ctx2, {
          type: 'bar',
          data: {
            labels: data.deptDist.map(x => x.name),
            datasets: [{
              label: '教师数',
              data: data.deptDist.map(x => x.count),
              backgroundColor: ctx => {
                const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 280);
                g.addColorStop(0, '#6366f1');
                g.addColorStop(1, '#a5b4fc');
                return g;
              },
              borderRadius: 6,
              barThickness: 18
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
              legend: { display: false },
              tooltip: { callbacks: { label: ctx => ctx.parsed.x + ' 位教师' } }
            },
            scales: {
              x: { grid: { color: c.grid }, ticks: { color: c.text } },
              y: { grid: { display: false }, ticks: { color: c.text, font: { size: 11 } } }
            }
          }
        });
      }

      // 课程周分布
      if (data.weekdayDist) {
        if (chartWeekday) chartWeekday.destroy();
        const ctx3 = document.getElementById('chartWeekday').getContext('2d');
        const labels = ['周一','周二','周三','周四','周五','周六','周日'];
        const values = labels.map((_, i) => {
          const found = data.weekdayDist.find(x => x.weekday === (i + 1));
          return found ? found.count : 0;
        });
        chartWeekday = new Chart(ctx3, {
          type: 'line',
          data: {
            labels: labels,
            datasets: [{
              label: '课程数',
              data: values,
              borderColor: '#6366f1',
              backgroundColor: ctx => {
                const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 280);
                g.addColorStop(0, 'rgba(99,102,241,0.3)');
                g.addColorStop(1, 'rgba(99,102,241,0)');
                return g;
              },
              fill: true,
              tension: 0.4,
              pointBackgroundColor: '#fff',
              pointBorderColor: '#6366f1',
              pointBorderWidth: 2,
              pointRadius: 4,
              pointHoverRadius: 6
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: { display: false }
            },
            scales: {
              y: { beginAtZero: true, grid: { color: c.grid }, ticks: { color: c.text, stepSize: 1 } },
              x: { grid: { display: false }, ticks: { color: c.text } }
            }
          }
        });
      }
    }

    // 主题切换时重绘图表
    document.addEventListener('themechange', loadCharts);

    // ============================================================
    // 其他列表
    // ============================================================
    async function loadTopTeachers() {
      const data = await fetchJson('../../api/get_top_teachers.php?limit=5');
      const list = (data && data.data) || data || [];
      const c = document.getElementById('topTeachers');
      if (!list.length) {
        c.innerHTML = '<div class="text-center text-muted" style="padding:30px;">暂无数据</div>';
        return;
      }
      const rankClass = ['gold','silver','bronze'];
      c.innerHTML = list.map((t, i) =>
        '<div class="ranking-item">' +
          '<div class="ranking-num ' + (rankClass[i] || 'normal') + '">' + (i + 1) + '</div>' +
          '<div class="ranking-info">' +
            '<div class="ranking-name">' + escapeHtml(t.name) + '</div>' +
            '<div class="ranking-meta">' + escapeHtml(t.title || '') + ' · ' + escapeHtml(t.department_name || '') + '</div>' +
          '</div>' +
          '<div class="ranking-value">' + (t.fav_count || 0) + ' ⭐</div>' +
        '</div>'
      ).join('');
    }

    async function loadLatestCourses() {
      const data = await fetchJson('../../api/get_courses.php?limit=6');
      const list = (data && data.data) || data || [];
      const c = document.getElementById('latestCourses');
      if (!list.length) {
        c.innerHTML = '<div class="text-center text-muted" style="padding:30px;">暂无数据</div>';
        return;
      }
      const weekdays = ['', '周一', '周二', '周三', '周四', '周五', '周六', '周日'];
      c.innerHTML = list.map(cs =>
        '<div class="list-item">' +
          '<div class="list-avatar" style="background:var(--gradient-cyan);">📚</div>' +
          '<div style="flex:1;min-width:0;">' +
            '<div class="title">' + escapeHtml(cs.name) + ' <small style="color:var(--text-tertiary);font-weight:400;">' + escapeHtml(cs.code || '') + '</small></div>' +
            '<div class="meta">' +
              '<span>👨‍🏫 ' + escapeHtml(cs.teacher_name || '未指定') + '</span>' +
              '<span>📅 ' + (cs.weekday ? weekdays[cs.weekday] : '-') + '</span>' +
            '</div>' +
          '</div>' +
        '</div>'
      ).join('');
    }

    async function loadActivity() {
      const data = await fetchJson('../../api/get_logs.php?limit=10');
      const list = (data && data.data) || data || [];
      const c = document.getElementById('activityFeed');
      if (!list.length) {
        c.innerHTML = '<div class="text-center text-muted" style="padding:30px;">暂无活动</div>';
        return;
      }
      const iconMap = {
        login: { icon: '🔓', cls: 'success' },
        logout: { icon: '🔒', cls: '' },
        create: { icon: '➕', cls: 'success' },
        update: { icon: '✏️', cls: 'info' },
        delete: { icon: '🗑️', cls: 'danger' },
        upload: { icon: '📤', cls: 'info' }
      };
      c.innerHTML = list.map(l => {
        const m = iconMap[l.action] || { icon: '📌', cls: '' };
        const t = new Date(l.created_at);
        const time = (t.getMonth() + 1) + '-' + t.getDate() + ' ' + t.getHours() + ':' + String(t.getMinutes()).padStart(2,'0');
        return '<div class="activity-item">' +
          '<div class="activity-icon ' + m.cls + '">' + m.icon + '</div>' +
          '<div class="activity-body">' +
            '<div class="activity-text">' +
              '<b>' + escapeHtml(l.real_name || l.username || '系统') + '</b> ' + escapeHtml(l.description || l.action || '') +
            '</div>' +
            '<div class="activity-time">' + time + '</div>' +
          '</div>' +
        '</div>';
      }).join('');
    }

    // ============================================================
    // 初始化
    // ============================================================
    document.addEventListener('DOMContentLoaded', function() {
      loadStats();
      loadCharts();
      loadTopTeachers();
      loadLatestCourses();
      loadActivity();

      // 监听主题变化，更新图表
      const obs = new MutationObserver(() => loadCharts());
      obs.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
    });
  </script>
</body>
</html>
