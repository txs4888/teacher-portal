<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>我的评价 - 教师资料查询系统</title>
  <link rel="stylesheet" href="../../css/style.css">
  <style>
    .review-stat {
      background: var(--gradient-hero);
      border-radius: var(--radius-xl);
      padding: 24px 28px;
      color: #fff;
      margin-bottom: 20px;
      position: relative;
      overflow: hidden;
      box-shadow: var(--shadow-lg);
    }
    .review-stat::before {
      content: '';
      position: absolute;
      top: -30%; right: -20%;
      width: 50%; height: 150%;
      background: radial-gradient(circle, rgba(236,72,153,0.3) 0%, transparent 60%);
    }
    .review-stat::after {
      content: '';
      position: absolute;
      bottom: -30%; left: -10%;
      width: 50%; height: 150%;
      background: radial-gradient(circle, rgba(99,102,241,0.3) 0%, transparent 60%);
    }
    .review-stat .content { position: relative; z-index: 1; display: flex; align-items: center; gap: 24px; }
    .review-stat .big {
      font-size: 3rem;
      font-weight: 800;
      background: linear-gradient(135deg, #fbbf24, #ec4899);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .review-stat .info { flex: 1; }
    .review-stat .info h2 { font-size: 1.2rem; font-weight: 700; margin-bottom: 4px; }
    .review-stat .info p { font-size: 0.85rem; opacity: 0.8; }
    .review-stat .stars { color: #fbbf24; font-size: 18px; letter-spacing: 2px; }

    .review-stat .content { display: flex; align-items: stretch; gap: 0; }
    .review-stat .stat-item { flex: 1; display: flex; align-items: center; gap: 18px; padding: 0 12px; }
    .review-stat .stat-item:first-child { padding-left: 0; }
    .review-stat .stat-item:last-child { padding-right: 0; }
    .review-stat .stat-divider { width: 1px; background: rgba(255,255,255,0.2); align-self: stretch; }
    .review-stat .info { flex: 1; }
    .review-stat .info h2 { font-size: 1.1rem; font-weight: 700; margin-bottom: 4px; }
    .review-stat .info p { font-size: 0.82rem; opacity: 0.8; }

    .filter-tabs {
      display: flex;
      gap: 8px;
      margin-bottom: 18px;
      flex-wrap: wrap;
    }
    .filter-tabs .tab {
      padding: 9px 16px;
      background: var(--bg-elevated);
      border: 1px solid var(--border);
      border-radius: 20px;
      cursor: pointer;
      font-size: 0.88rem;
      font-weight: 500;
      color: var(--text-secondary);
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .filter-tabs .tab:hover { border-color: var(--primary); color: var(--primary); }
    .filter-tabs .tab.active {
      background: var(--gradient-primary);
      color: #fff;
      border-color: transparent;
      box-shadow: 0 4px 12px rgba(99,102,241,0.3);
    }
    .filter-tabs .tab .badge {
      background: rgba(255,255,255,0.25);
      color: inherit;
      padding: 1px 8px;
      border-radius: 10px;
      font-size: 0.72rem;
      font-weight: 700;
    }
    .filter-tabs .tab:not(.active) .badge {
      background: var(--bg-muted);
      color: var(--text-tertiary);
    }

    .review-card {
      transition: all 0.2s;
      border-left: 3px solid transparent;
    }
    .review-card:hover {
      border-left-color: var(--primary);
      transform: translateX(2px);
      box-shadow: var(--shadow-md);
    }
    .review-head {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 14px;
    }
    .review-avatar {
      width: 48px; height: 48px;
      border-radius: 50%;
      overflow: hidden;
      flex-shrink: 0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .review-info { flex: 1; min-width: 0; }
    .review-teacher-name { font-weight: 700; color: var(--text-primary); font-size: 1rem; }
    .review-teacher-meta { font-size: 0.78rem; color: var(--text-tertiary); margin-top: 2px; }
    .review-right { text-align: right; flex-shrink: 0; }
    .review-stars-big { color: #fbbf24; font-size: 1.05rem; letter-spacing: 2px; }
    .review-date { font-size: 0.72rem; color: var(--text-tertiary); margin-top: 4px; }

    .review-content {
      color: var(--text-primary);
      line-height: 1.7;
      padding: 14px 16px;
      background: var(--bg-subtle);
      border-radius: var(--radius);
      border-left: 3px solid var(--primary);
      font-size: 0.95rem;
      margin-bottom: 12px;
    }

    .review-reply {
      background: linear-gradient(135deg, rgba(99,102,241,0.06), rgba(236,72,153,0.04));
      border: 1px solid rgba(99,102,241,0.15);
      border-radius: var(--radius);
      padding: 14px 16px;
      margin-bottom: 12px;
    }
    .review-reply .reply-head {
      font-weight: 700;
      color: var(--primary);
      font-size: 0.85rem;
      margin-bottom: 6px;
    }
    .review-reply .reply-content {
      color: var(--text-secondary);
      line-height: 1.6;
      font-size: 0.92rem;
    }

    .review-pending {
      padding: 10px 14px;
      background: var(--bg-muted);
      border-radius: var(--radius);
      font-size: 0.85rem;
      color: var(--text-tertiary);
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .review-actions {
      display: flex;
      gap: 8px;
      margin-top: 4px;
    }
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
          <div class="nav-item" data-page="dashboard"><span class="icon">📊</span> 控制台</div>
          <div class="nav-item" data-page="teachers"><span class="icon">👨‍🏫</span> 浏览教师</div>
          <div class="nav-item" data-page="search"><span class="icon">🔍</span> 搜索教师</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">我的</div>
          <div class="nav-item" data-page="favorites"><span class="icon">⭐</span> 我的关注</div>
          <div class="nav-item" data-page="schedule"><span class="icon">📅</span> 课程表</div>
          <div class="nav-item active" data-page="my-reviews"><span class="icon">💬</span> 我的评价</div>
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
          <div class="page-title-icon">💬</div>
          <div>
            <div class="page-title">我的评价</div>
            <div class="page-subtitle">查看你对教师的评价与教师回复</div>
          </div>
        </div>
        <div class="topbar-actions">
          <div class="user-dropdown">
            <div class="avatar"><?php echo mb_substr($_SESSION['real_name'], 0, 1); ?></div>
            <span><?php echo htmlspecialchars($_SESSION['real_name']); ?></span>
          </div>
        </div>
      </header>

      <div class="content-area">
        <div class="page-header">
          <div>
            <h2>我的评价</h2>
            <p>查看、修改你对教师的评价</p>
          </div>
          <a href="teachers.php" class="btn btn-primary">➕ 评价新教师</a>
        </div>

        <div class="review-stat fade-in-up">
          <div class="content">
            <div class="stat-item">
              <div class="big" id="statCount">0</div>
              <div class="info">
                <h2>总评价数</h2>
                <p>你留下的每条评价都很珍贵</p>
              </div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
              <div class="big" id="statAvg">0.0</div>
              <div class="info">
                <h2>平均评分</h2>
                <p id="statAvgStars" class="stars">☆☆☆☆☆</p>
              </div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
              <div class="big" id="statPending">0</div>
              <div class="info">
                <h2>待回复</h2>
                <p>教师还未回复的评价</p>
              </div>
            </div>
          </div>
        </div>

        <div class="filter-tabs fade-in-up">
          <button class="tab active" data-filter="all">📋 全部 <span class="badge" id="countAll">0</span></button>
          <button class="tab" data-filter="replied">✅ 已回复 <span class="badge" id="countReplied">0</span></button>
          <button class="tab" data-filter="pending">⏳ 待回复 <span class="badge" id="countPending">0</span></button>
        </div>

        <div id="reviewsList">
          <div class="text-center text-muted" style="padding:40px;">加载中...</div>
        </div>
      </div>
    </main>
  </div>

  <script src="../../js/app.js"></script>
  <script>
    let allReviews = [];
    let currentFilter = 'all';

    async function loadReviews() {
      const data = await fetchJson('../../api/get_my_reviews.php');
      allReviews = (data && data.data) || data || [];
      updateStats();
      renderList();
      bindFilters();
    }

    function updateStats() {
      const total = allReviews.length;
      const replied = allReviews.filter(r => r.reply).length;
      const pending = total - replied;
      const sum = allReviews.reduce((a, r) => a + r.rating, 0);
      const avg = total ? (sum / total).toFixed(1) : '0.0';

      document.getElementById('statCount').textContent = total;
      document.getElementById('statAvg').textContent = avg;
      const avgRounded = Math.round(parseFloat(avg));
      document.getElementById('statAvgStars').textContent = '★'.repeat(avgRounded) + '☆'.repeat(5 - avgRounded);
      document.getElementById('statPending').textContent = pending;

      document.getElementById('countAll').textContent = total;
      document.getElementById('countReplied').textContent = replied;
      document.getElementById('countPending').textContent = pending;
    }

    function bindFilters() {
      document.querySelectorAll('.filter-tabs .tab').forEach(btn => {
        btn.addEventListener('click', () => {
          document.querySelectorAll('.filter-tabs .tab').forEach(b => b.classList.remove('active'));
          btn.classList.add('active');
          currentFilter = btn.dataset.filter;
          renderList();
        });
      });
    }

    function renderList() {
      const c = document.getElementById('reviewsList');
      const list = allReviews.filter(r => {
        if (currentFilter === 'replied') return !!r.reply;
        if (currentFilter === 'pending') return !r.reply;
        return true;
      });

      if (!allReviews.length) {
        c.innerHTML = '<div class="card fade-in-up"><div class="card-body text-center" style="padding:60px 20px;">' +
          '<div style="font-size:4rem;margin-bottom:16px;opacity:0.5;">💬</div>' +
          '<h3 style="margin-bottom:8px;">还没有评价</h3>' +
          '<p class="text-muted" style="margin-bottom:20px;">去 <a href="teachers.php" style="color:var(--primary);font-weight:600;">浏览教师</a> 给喜欢的老师打分吧</p>' +
          '<a href="teachers.php" class="btn btn-primary">👨‍🏫 去评价</a>' +
        '</div></div>';
        return;
      }

      if (!list.length) {
        c.innerHTML = '<div class="card"><div class="card-body text-center text-muted" style="padding:50px;">' +
          '<div style="font-size:3rem;margin-bottom:12px;opacity:0.5;">🔍</div>' +
          '<p>该筛选下暂无评价</p></div></div>';
        return;
      }

      c.innerHTML = list.map((r, i) => {
        const rStars = '★'.repeat(r.rating) + '☆'.repeat(5 - r.rating);
        const t = new Date(r.created_at);
        const dateStr = t.getFullYear() + '-' + String(t.getMonth()+1).padStart(2,'0') + '-' + String(t.getDate()).padStart(2,'0');
        const hourStr = String(t.getHours()).padStart(2,'0') + ':' + String(t.getMinutes()).padStart(2,'0');
        const avatar = r.teacher_photo
          ? '<img src="../../uploads/' + r.teacher_photo + '" onerror="this.outerHTML=\'<div style=width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:var(--gradient-primary);color:#fff;font-weight:700;font-size:18px;>' + (r.teacher_name || '?').charAt(0) + '</div>\'">'
          : '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:var(--gradient-primary);color:#fff;font-weight:700;font-size:18px;">' + (r.teacher_name || '?').charAt(0) + '</div>';
        return '<div class="card fade-in-up review-card" style="animation-delay:' + (i * 0.05) + 's">' +
          '<div class="card-body">' +
            '<div class="review-head">' +
              '<div class="review-avatar">' + avatar + '</div>' +
              '<div class="review-info">' +
                '<div class="review-teacher-name">' + escapeHtml(r.teacher_name || '?') + '</div>' +
                '<div class="review-teacher-meta">' + escapeHtml(r.teacher_title || '') + ' · ' + escapeHtml(r.teacher_dept || '') + '</div>' +
              '</div>' +
              '<div class="review-right">' +
                '<div class="review-stars-big">' + rStars + '</div>' +
                '<div class="review-date">📅 ' + dateStr + ' ' + hourStr + '</div>' +
              '</div>' +
            '</div>' +
            '<div class="review-content">' + escapeHtml(r.content) + '</div>' +
            (r.reply
              ? '<div class="review-reply"><div class="reply-head">👨‍🏫 ' + escapeHtml(r.teacher_name || '教师') + ' 的回复</div><div class="reply-content">' + escapeHtml(r.reply) + '</div></div>'
              : '<div class="review-pending">⏳ 等待教师回复中...</div>') +
            '<div class="review-actions">' +
              '<a class="btn btn-sm btn-outline" href="../teacher/profile_page.php?id=' + r.teacher_id + '" target="_blank">👤 查看主页</a>' +
              '<button class="btn btn-sm btn-outline" onclick="editReview(' + r.teacher_id + ')">✏️ 修改评价</button>' +
              '<button class="btn btn-sm btn-danger" onclick="deleteReview(' + r.id + ')">🗑️ 删除评价</button>' +
            '</div>' +
          '</div>' +
        '</div>';
      }).join('');
    }

    function editReview(teacherId) {
      location.href = 'teachers.php?review=' + teacherId;
    }

    async function deleteReview(reviewId) {
      // 二次确认
      const ok = confirm('确定要删除这条评价吗？\\n\\n⚠️ 删除后无法恢复！');
      if (!ok) return;
      const res = await api('../../api/delete_review.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: reviewId })
      });
      if (res.success) {
        toast.success(res.message || '删除成功');
        loadReviews();
      } else {
        toast.error(res.message || '删除失败');
      }
    }

    document.addEventListener('DOMContentLoaded', loadReviews);
  </script>
</body>
</html>
