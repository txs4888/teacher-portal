<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>浏览教师 - 教师资料查询系统</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
  <div class="dashboard-wrapper">
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <div class="logo-area">
          <div class="logo-icon">
            <img src="../../images/logo.png" alt="logo">
          </div>
          <div class="logo-text">
            <h2>吉林师范大学</h2>
            <p>教师资料查询系统</p>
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
          <div class="nav-item active" data-page="teachers"><span class="icon">👨‍🏫</span> 浏览教师</div>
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
        <button class="toggle-sidebar" onclick="toggleSidebar()">☰</button>
        <div class="page-title-wrap">
          <div class="page-title-icon">👨‍🏫</div>
          <div>
            <div class="page-title">浏览教师</div>
            <div class="page-subtitle">查看院系教师信息，寻找感兴趣的课程</div>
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
          <h2>所有教师</h2>
          <p>发现感兴趣的教师，关注后查看他们的课程</p>
        </div>

        <div class="search-bar">
          <div class="search-input-wrap">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchKeyword" placeholder="搜索姓名/研究方向..." onkeyup="if(event.keyCode===13)loadTeachers()">
          </div>
          <select id="filterDept" class="form-control" style="max-width:180px;" onchange="loadTeachers()">
            <option value="">全部院系</option>
          </select>
          <select id="filterTitle" class="form-control" style="max-width:150px;" onchange="loadTeachers()">
            <option value="">全部职称</option>
            <option value="教授">教授</option>
            <option value="副教授">副教授</option>
            <option value="讲师">讲师</option>
            <option value="助教">助教</option>
          </select>
          <button class="btn btn-primary" onclick="loadTeachers()">🔍 搜索</button>
        </div>

        <div class="teacher-grid" id="teacherGrid">
          <div class="text-center text-muted" style="padding:50px;">加载中...</div>
        </div>
      </div>
    </main>
  </div>

  <!-- 教师详情模态框 -->
  <div class="modal-overlay" id="detailModal">
    <div class="modal-box" style="max-width:720px;">
      <div class="modal-header">
        <h3 id="detailTitle">教师详情</h3>
        <button class="close-btn" onclick="closeModal()">×</button>
      </div>
      <div class="modal-body" id="detailContent" style="padding:20px;">
        <div style="text-align:center;">加载中...</div>
      </div>
    </div>
  </div>

  <!-- 评价模态框 -->
  <div class="modal-overlay" id="reviewModal">
    <div class="modal-box" style="max-width:540px;">
      <div class="modal-header">
        <h3 id="reviewModalTitle">💬 评价教师</h3>
        <button class="close-btn" onclick="closeReviewModal()">×</button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="reviewTeacherId">
        <div class="form-group">
          <label>评分</label>
          <div class="star-input" id="starInput">
            <span data-v="1">★</span>
            <span data-v="2">★</span>
            <span data-v="3">★</span>
            <span data-v="4">★</span>
            <span data-v="5">★</span>
          </div>
          <input type="hidden" id="reviewRating" value="5">
        </div>
        <div class="form-group">
          <label>评价内容</label>
          <textarea id="reviewContent" class="form-control" rows="5" placeholder="分享你对这位老师的看法..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeReviewModal()">取消</button>
        <button class="btn btn-primary" onclick="submitReview()">💾 提交评价</button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      loadDepartments();
      loadTeachers();
    });

    function loadDepartments() {
      fetch('api/get_departments.php')
        .then(r => r.json())
        .then(function(data) {
          var options = '';
          for (var i = 0; i < data.length; i++) {
            options += '<option value="' + data[i].id + '">' + escapeHtml(data[i].name) + '</option>';
          }
          document.getElementById('filterDept').innerHTML = '<option value="">全部院系</option>' + options;
        });
    }

    function loadTeachers() {
      var keyword = document.getElementById('searchKeyword').value;
      var dept = document.getElementById('filterDept').value;
      var title = document.getElementById('filterTitle').value;
      var params = new URLSearchParams({ keyword: keyword, department_id: dept, title: title });
      fetch('api/get_teachers.php?' + params)
        .then(r => r.json())
        .then(renderTeachers);
    }

    function renderTeachers(data) {
      var grid = document.getElementById('teacherGrid');
      if (!data || data.length === 0) {
        grid.innerHTML = '<div class="text-center text-muted" style="padding:50px;grid-column:1/-1;">没有找到符合条件的教师</div>';
        return;
      }

      var html = '';
      for (var i = 0; i < data.length; i++) {
        var t = data[i];
        var avatarHtml = '👨‍🏫';
        if (t.photo) {
          avatarHtml = '<img src="../../uploads/' + t.photo + '" style="width:100%;height:100%;object-fit:cover;" onerror="this.parentElement.innerHTML=\'👨‍🏫\'">';
        }
        var tags = '';
        if (t.research_area) {
          var areas = t.research_area.split(',');
          for (var j = 0; j < areas.length; j++) {
            var area = areas[j].trim();
            if (area) tags += '<span class="tag">' + escapeHtml(area) + '</span>';
          }
        }
        html += '<div class="teacher-card">' +
          '<div class="card-header">' +
            '<div class="teacher-avatar">' + avatarHtml + '</div>' +
            '<div class="teacher-name">' + escapeHtml(t.name) + '</div>' +
            '<div class="teacher-title">' + escapeHtml(t.title || '未设置职称') + '</div>' +
          '</div>' +
          '<div class="card-body">' +
            '<div class="info-row"><span class="icon">🏛️</span><span class="label">院系</span><span class="value">' + escapeHtml(t.department_name || '-') + '</span></div>' +
            '<div class="info-row"><span class="icon">📍</span><span class="label">办公室</span><span class="value">' + escapeHtml(t.office_location || '-') + '</span></div>' +
            '<div class="info-row"><span class="icon">📧</span><span class="label">邮箱</span><span class="value">' + escapeHtml(t.email || '-') + '</span></div>' +
            '<div class="research-area">' + tags + '</div>' +
          '</div>' +
          '<div class="card-footer">' +
            '<button class="btn btn-sm btn-outline" onclick="viewDetail(' + t.id + ')">📋 详情</button>' +
            '<a class="btn btn-sm btn-outline" href="../teacher/profile_page.php?id=' + t.id + '" target="_blank">🌐 简介页</a>' +
            '<button class="btn btn-sm ' + (t.is_favorited ? 'btn-warning' : 'btn-primary') + '" onclick="toggleFavorite(' + t.id + ', this)">' + (t.is_favorited ? '⭐ 已关注' : '☆ 关注') + '</button>' +
          '</div>' +
        '</div>';
      }
      grid.innerHTML = html;
    }

    function viewDetail(id) {
      document.getElementById('detailContent').innerHTML = '<div style="text-align:center;padding:40px;">加载中...</div>';
      document.getElementById('detailModal').classList.add('show');
      Promise.all([
        fetch('api/get_teacher.php?id=' + id).then(r => r.json()),
        fetch('api/get_reviews.php?teacher_id=' + id).then(r => r.json())
      ]).then(function([t, reviewsData]) {
          const reviews = (reviewsData && reviewsData.data) || reviewsData || [];
          const avgRating = reviews.length > 0 ? (reviews.reduce((s, r) => s + r.rating, 0) / reviews.length).toFixed(1) : 0;
          const tags = '';
          if (t.research_area) {
            var areas = t.research_area.split(',');
            for (var j = 0; j < areas.length; j++) {
              var area = areas[j].trim();
              if (area) tags += '<span class="tag">' + escapeHtml(area) + '</span>';
            }
          }
          // 评价列表 HTML
          let reviewsHtml = '';
          if (reviews.length) {
            reviewsHtml = reviews.slice(0, 5).map(r => {
              const rStars = '★'.repeat(r.rating) + '☆'.repeat(5 - r.rating);
              const replyHtml = r.reply
                ? '<div class="review-reply"><div class="reply-name">👨‍🏫 ' + escapeHtml(t.name) + ' 回复</div><div class="reply-content">' + escapeHtml(r.reply) + '</div></div>'
                : '';
              const dt = new Date(r.created_at);
              const dateStr = (dt.getMonth()+1) + '-' + dt.getDate();
              return '<div class="review-card">' +
                '<div class="review-header">' +
                  '<div class="review-avatar">' + (r.student_name || '?').charAt(0) + '</div>' +
                  '<div class="review-meta">' +
                    '<div class="name">' + escapeHtml(r.student_name) + '</div>' +
                    '<div class="date">' + dateStr + '</div>' +
                  '</div>' +
                  '<div class="review-stars">' + rStars + '</div>' +
                '</div>' +
                '<div class="review-content">' + escapeHtml(r.content) + '</div>' +
                replyHtml +
              '</div>';
            }).join('');
          } else {
            reviewsHtml = '<div class="text-center text-muted" style="padding:20px;">还没有评价</div>';
          }
          const stars = '★'.repeat(Math.round(avgRating)) + '☆'.repeat(5 - Math.round(avgRating));
          document.getElementById('detailTitle').textContent = '👨‍🏫 ' + escapeHtml(t.name);
          document.getElementById('detailContent').innerHTML =
            '<div style="display:flex;gap:20px;margin-bottom:20px;">' +
              '<div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-light));display:flex;align-items:center;justify-content:center;font-size:32px;color:white;flex-shrink:0;">' +
                (t.photo ? '<img src="../../uploads/' + t.photo + '" style="width:100%;height:100%;object-fit:cover;border-radius:50%;" onerror="this.parentElement.innerHTML=\'👨‍🏫\'">' : '👨‍🏫') +
              '</div>' +
              '<div style="flex:1;">' +
                '<h2 style="margin:0 0 4px;">' + escapeHtml(t.name) + '</h2>' +
                '<p style="margin:0;color:#666;">' + escapeHtml(t.title || '') + ' | ' + escapeHtml(t.department_name || '') + '</p>' +
                '<p style="margin:4px 0 0;color:#888;font-size:0.85rem;">' + escapeHtml(t.education || '') + '</p>' +
                (reviews.length ? '<div class="rating-display" style="margin-top:8px;"><span class="stars">' + stars + '</span> <span class="score">' + avgRating + '</span> <span class="count">(' + reviews.length + ' 条评价)</span></div>' : '') +
              '</div>' +
            '</div>' +
            '<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">' +
              '<div style="padding:12px;background:var(--gray-50);border-radius:var(--radius);"><strong>📍 办公室</strong><br>' + escapeHtml(t.office_location || '-') + '</div>' +
              '<div style="padding:12px;background:var(--gray-50);border-radius:var(--radius);"><strong>📞 办公电话</strong><br>' + escapeHtml(t.office_phone || '-') + '</div>' +
              '<div style="padding:12px;background:var(--gray-50);border-radius:var(--radius);"><strong>📧 邮箱</strong><br>' + escapeHtml(t.email || '-') + '</div>' +
              '<div style="padding:12px;background:var(--gray-50);border-radius:var(--radius);"><strong>🏛️ 职务</strong><br>' + escapeHtml(t.position || '-') + '</div>' +
            '</div>' +
            '<div style="margin-bottom:16px;">' +
              '<strong style="display:block;margin-bottom:8px;">🔬 研究方向</strong><div class="research-area">' + tags + '</div>' +
            '</div>' +
            '<div>' +
              '<strong style="display:block;margin-bottom:8px;">📝 个人简介</strong>' +
              '<p style="color:#555;line-height:1.6;">' + escapeHtml(t.introduction || '暂无简介') + '</p>' +
            '</div>' +
            '<div style="margin-top:20px;display:flex;gap:10px;flex-wrap:wrap;">' +
              '<button class="btn btn-primary" onclick="viewTeacherCourses(' + t.id + ', \'' + escapeHtml(t.name) + '\')">📚 查看课程</button>' +
              '<button class="btn btn-warning" onclick="openReviewModal(' + t.id + ', \'' + escapeHtml(t.name) + '\')">⭐ 评价教师</button>' +
              '<button class="btn ' + (t.is_favorited ? 'btn-warning' : 'btn-outline') + '" onclick="toggleFavorite(' + t.id + '); closeModal();">★ ' + (t.is_favorited ? '已关注' : '关注') + '</button>' +
            '</div>' +
            '<div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--border);">' +
              '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">' +
                '<strong style="font-size:1rem;">💬 学生评价 (' + reviews.length + ')</strong>' +
                '<button class="btn btn-sm btn-warning" onclick="openReviewModal(' + t.id + ', \'' + escapeHtml(t.name) + '\')">+ 写评价</button>' +
              '</div>' +
              reviewsHtml +
            '</div>';
        });
    }

    // 评价模态框
    function openReviewModal(teacherId, teacherName) {
      document.getElementById('reviewTeacherId').value = teacherId;
      document.getElementById('reviewModalTitle').textContent = '💬 评价 ' + teacherName;
      document.getElementById('reviewContent').value = '';
      document.getElementById('reviewRating').value = 5;
      document.querySelectorAll('#starInput span').forEach(s => {
        s.classList.toggle('active', parseInt(s.dataset.v) <= 5);
      });
      // 检查是否已评价
      fetch('api/get_my_reviews.php').then(r => r.json()).then(data => {
        const list = (data.data || []);
        const existing = list.find(x => x.teacher_id == teacherId);
        if (existing) {
          document.getElementById('reviewContent').value = existing.content;
          document.getElementById('reviewRating').value = existing.rating;
          document.querySelectorAll('#starInput span').forEach(s => {
            s.classList.toggle('active', parseInt(s.dataset.v) <= existing.rating);
          });
        }
      });
      openModal('reviewModal');
    }

    function closeReviewModal() { closeModal('reviewModal'); }

    function setRating(v) {
      document.getElementById('reviewRating').value = v;
      document.querySelectorAll('#starInput span').forEach(s => {
        s.classList.toggle('active', parseInt(s.dataset.v) <= v);
      });
    }

    async function submitReview() {
      const teacherId = document.getElementById('reviewTeacherId').value;
      const rating = document.getElementById('reviewRating').value;
      const content = document.getElementById('reviewContent').value.trim();
      if (!content) { toast.warning('请填写评价内容'); return; }
      const formData = new FormData();
      formData.append('teacher_id', teacherId);
      formData.append('rating', rating);
      formData.append('content', content);
      const res = await fetch('api/save_review.php', { method: 'POST', body: formData });
      const data = await res.json();
      if (data.success) {
        toast.success(data.message || '评价成功');
        closeReviewModal();
        // 重新打开详情刷新
        setTimeout(() => viewDetail(teacherId), 300);
      } else {
        toast.error(data.message || '评价失败');
      }
    }

    // 星级交互
    document.addEventListener('DOMContentLoaded', function() {
      const stars = document.querySelectorAll('#starInput span');
      stars.forEach(s => {
        s.addEventListener('mouseenter', () => {
          const v = parseInt(s.dataset.v);
          stars.forEach(x => x.classList.toggle('active', parseInt(x.dataset.v) <= v));
        });
        s.addEventListener('mouseleave', () => {
          const cur = parseInt(document.getElementById('reviewRating').value);
          stars.forEach(x => x.classList.toggle('active', parseInt(x.dataset.v) <= cur));
        });
        s.addEventListener('click', () => setRating(parseInt(s.dataset.v)));
      });
    });

    function viewTeacherCourses(id, name) {
      fetch('api/get_teacher_courses.php?teacher_id=' + id)
        .then(r => r.json())
        .then(function(courses) {
          if (!courses || courses.length === 0) {
            alert('该老师暂无课程');
            return;
          }
          var list = courses.map(function(c) {
            return '📚 ' + escapeHtml(c.name) + '\n   ⏰ 周' + c.weekday + ' 第' + c.start_section + '-' + c.end_section + '节\n   📍 ' + (c.location || '待定') + '\n   👥 ' + c.current_count + '/' + c.capacity + '人';
          }).join('\n\n');
          alert('📚 ' + name + ' 的课程:\n\n' + list);
        });
    }

    function toggleFavorite(teacherId, btn) {
      fetch('api/toggle_favorite.php?teacher_id=' + teacherId, { method: 'POST' })
        .then(r => r.json())
        .then(function(data) {
          alert(data.message);
          if (data.success) loadTeachers();
        });
    }

    function closeModal() {
      document.getElementById('detailModal').classList.remove('show');
    }

    function escapeHtml(text) {
      var d = document.createElement('div');
      d.textContent = text || '';
      return d.innerHTML;
    }

    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('open');
    }

    document.querySelectorAll('.nav-item[data-page]').forEach(function(item) {
      item.addEventListener('click', function() {
        var page = this.dataset.page;
        if (page) location.href = page + '.php';
      });
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') closeModal();
    });
  </script>
  <script src="../../js/app.js"></script>
</body>
</html>