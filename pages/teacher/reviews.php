<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>学生评价 - 教师资料查询系统</title>
  <link rel="stylesheet" href="../../css/style.css">
  <style>
    .review-stat-grid {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 16px;
      margin-bottom: 20px;
    }
    @media (max-width: 768px) { .review-stat-grid { grid-template-columns: 1fr; } }

    .stat-box {
      background: var(--bg-elevated);
      border-radius: var(--radius-lg);
      padding: 24px;
      box-shadow: var(--shadow-sm);
      border: 1px solid var(--border);
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .stat-box::before {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 3px;
      background: var(--gradient-primary);
    }
    .stat-box .num {
      font-size: 2.4rem;
      font-weight: 800;
      background: var(--gradient-primary);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      line-height: 1.1;
    }
    .stat-box .lbl {
      font-size: 0.85rem;
      color: var(--text-tertiary);
      margin-top: 4px;
    }
    .stat-box .stars {
      color: #f59e0b;
      font-size: 1.2rem;
      margin-top: 6px;
    }

    .distribution { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; font-size: 0.85rem; }
    .distribution .label { width: 30px; color: var(--text-tertiary); }
    .distribution .bar { flex: 1; height: 8px; background: var(--bg-muted); border-radius: 4px; overflow: hidden; }
    .distribution .bar-fill { height: 100%; background: linear-gradient(90deg, #f59e0b, #fbbf24); border-radius: 4px; transition: width 0.6s; }
    .distribution .count { width: 36px; text-align: right; color: var(--text-secondary); font-variant-numeric: tabular-nums; font-weight: 600; }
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
          <div class="nav-item" data-page="dashboard"><span class="icon">📊</span> 控制台</div>
          <div class="nav-item" data-page="profile"><span class="icon">👤</span> 我的资料</div>
          <div class="nav-item" data-page="my-courses"><span class="icon">📚</span> 我的课程</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">学生</div>
          <div class="nav-item" data-page="students"><span class="icon">👥</span> 关注我的学生</div>
          <div class="nav-item active" data-page="reviews"><span class="icon">💬</span> 学生评价</div>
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
            <div class="page-title">学生评价</div>
            <div class="page-subtitle">查看与回复学生评价</div>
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
            <h2>学生评价</h2>
            <p>查看学生对你的评价，回复以拉近与学生的距离</p>
          </div>
        </div>

        <div class="review-stat-grid fade-in-up" id="statGrid"></div>

        <div class="card fade-in-up">
          <div class="card-header">
            <h3>所有评价</h3>
            <div style="display:flex;gap:8px;">
              <select id="filterRating" class="form-control" style="padding:6px 32px 6px 10px;font-size:13px;" onchange="loadReviews()">
                <option value="">全部评分</option>
                <option value="5">⭐⭐⭐⭐⭐ 5星</option>
                <option value="4">⭐⭐⭐⭐ 4星</option>
                <option value="3">⭐⭐⭐ 3星</option>
                <option value="2">⭐⭐ 2星</option>
                <option value="1">⭐ 1星</option>
              </select>
              <select id="filterReply" class="form-control" style="padding:6px 32px 6px 10px;font-size:13px;" onchange="loadReviews()">
                <option value="">全部</option>
                <option value="0">待回复</option>
                <option value="1">已回复</option>
              </select>
            </div>
          </div>
          <div class="card-body" id="reviewsList">
            <div class="text-center text-muted" style="padding:30px;">加载中...</div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- 回复模态框 -->
  <div class="modal-overlay" id="replyModal">
    <div class="modal-box" style="max-width:560px;">
      <div class="modal-header">
        <h3>💬 回复评价</h3>
        <button class="close-btn" onclick="closeReply()">×</button>
      </div>
      <div class="modal-body">
        <div id="reviewContext" style="padding:12px;background:var(--bg-muted);border-radius:var(--radius);margin-bottom:16px;font-size:0.9rem;"></div>
        <div class="form-group">
          <label>你的回复</label>
          <textarea id="replyContent" class="form-control" rows="4" placeholder="认真回复能拉近与学生的距离..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeReply()">取消</button>
        <button class="btn btn-primary" onclick="submitReply()">💾 提交回复</button>
      </div>
    </div>
  </div>

  <script src="../../js/app.js"></script>
  <script>
    let currentReplyId = null;

    async function loadStats() {
      const data = await fetchJson('../../api/get_received_reviews.php?limit=200');
      const list = (data && data.data) || [];
      const total = list.length;
      const avg = total > 0 ? (list.reduce((s, r) => s + r.rating, 0) / total).toFixed(1) : '0.0';
      const replyCount = list.filter(r => r.reply).length;

      // 评分分布
      const dist = [5,4,3,2,1].map(r => list.filter(x => x.rating === r).length);
      const distHtml = dist.map((cnt, i) => {
        const star = 5 - i;
        const pct = total > 0 ? (cnt / total * 100) : 0;
        return '<div class="distribution"><span class="label">' + star + '★</span><div class="bar"><div class="bar-fill" style="width:' + pct + '%"></div></div><span class="count">' + cnt + '</span></div>';
      }).join('');

      const stars = '★'.repeat(Math.round(parseFloat(avg))) + '☆'.repeat(5 - Math.round(parseFloat(avg)));

      document.getElementById('statGrid').innerHTML =
        '<div class="stat-box"><div class="num">' + total + '</div><div class="lbl">总评价数</div></div>' +
        '<div class="stat-box"><div class="num">' + avg + '</div><div class="stars">' + stars + '</div><div class="lbl">平均评分</div></div>' +
        '<div class="stat-box" style="text-align:left;padding:20px;"><div style="font-size:0.95rem;font-weight:600;margin-bottom:12px;">评分分布</div>' + distHtml + '</div>';
    }

    async function loadReviews() {
      const data = await fetchJson('../../api/get_received_reviews.php?limit=200');
      let list = (data && data.data) || [];

      const rating = document.getElementById('filterRating').value;
      const reply = document.getElementById('filterReply').value;
      if (rating) list = list.filter(r => String(r.rating) === rating);
      if (reply === '0') list = list.filter(r => !r.reply);
      if (reply === '1') list = list.filter(r => r.reply);

      const c = document.getElementById('reviewsList');
      if (!list.length) {
        c.innerHTML = '<div class="text-center text-muted" style="padding:40px;">还没有评价</div>';
        return;
      }

      c.innerHTML = list.map(r => {
        const stars = '★'.repeat(r.rating) + '☆'.repeat(5 - r.rating);
        const t = new Date(r.created_at);
        const dateStr = t.getFullYear() + '-' + String(t.getMonth()+1).padStart(2,'0') + '-' + String(t.getDate()).padStart(2,'0') + ' ' + String(t.getHours()).padStart(2,'0') + ':' + String(t.getMinutes()).padStart(2,'0');
        return '<div class="review-card">' +
          '<div class="review-header">' +
            '<div class="review-avatar">' + (r.student_name || '?').charAt(0) + '</div>' +
            '<div class="review-meta">' +
              '<div class="name">' + escapeHtml(r.student_name) + '</div>' +
              '<div class="date">' + dateStr + '</div>' +
            '</div>' +
            '<div class="review-stars">' + stars + '</div>' +
          '</div>' +
          '<div class="review-content">' + escapeHtml(r.content) + '</div>' +
          (r.reply
            ? '<div class="review-reply"><div class="reply-name">👨‍🏫 我的回复 · ' + (r.replied_at || '').substring(0, 16) + '</div><div class="reply-content">' + escapeHtml(r.reply) + '</div></div>'
            : '<div style="margin-top:12px;"><button class="btn btn-sm btn-primary" onclick="openReply(' + r.id + ')">💬 回复评价</button></div>'
          ) +
            '<div class="review-actions" style="margin-top:12px;display:flex;gap:8px;justify-content:flex-end;">' +
              '<button class="btn btn-sm btn-danger" onclick="deleteReview(' + r.id + ')">🗑️ 删除评价</button>' +
            '</div>' +
        '</div>';
      }).join('');
    }

    function openReply(id) {
      currentReplyId = id;
      // 找原评价内容
      fetchJson('../../api/get_received_reviews.php?limit=200').then(data => {
        const r = (data.data || []).find(x => x.id === id);
        if (r) {
          const stars = '★'.repeat(r.rating) + '☆'.repeat(5 - r.rating);
          document.getElementById('reviewContext').innerHTML =
            '<div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;"><strong>' + escapeHtml(r.student_name) + '</strong><span style="color:#f59e0b;">' + stars + '</span></div>' +
            '<div style="color:var(--text-secondary);">' + escapeHtml(r.content) + '</div>';
          document.getElementById('replyContent').value = r.reply || '';
        }
      });
      openModal('replyModal');
    }

    function closeReply() { closeModal('replyModal'); currentReplyId = null; }

    async function submitReply() {
      const content = document.getElementById('replyContent').value.trim();
      if (!content) { toast.warning('请输入回复内容'); return; }
      if (!currentReplyId) return;
      const res = await api('../../api/reply_review.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: currentReplyId, reply: content })
      });
      if (res.success) {
        toast.success('回复成功');
        closeReply();
        loadStats();
        loadReviews();
      } else {
        toast.error(res.message || '回复失败');
      }
    }

    async function deleteReview(reviewId) {
      const ok = confirm('确定要删除这条评价吗？\\n\\n⚠️ 删除后无法恢复！\\n\\学生的评价将从系统中移除。');
      if (!ok) return;
      const res = await api('../../api/teacher_delete_review.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: reviewId })
      });
      if (res.success) {
        toast.success(res.message || '删除成功');
        loadStats();
        loadReviews();
      } else {
        toast.error(res.message || '删除失败');
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      loadStats();
      loadReviews();
    });
  </script>
</body>
</html>
