<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>我的关注 - 教师资料查询系统</title>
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
          <div class="nav-item" data-page="teachers"><span class="icon">👨‍🏫</span> 浏览教师</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">首页</div>
          <div class="nav-item" data-page="teachers"><span class="icon">👨‍🏫</span> 浏览教师</div>
          <div class="nav-item" data-page="search"><span class="icon">🔍</span> 搜索教师</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">我的</div>
          <div class="nav-item active" data-page="favorites"><span class="icon">⭐</span> 我的关注</div>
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
          <div class="page-title-icon">⭐</div>
          <div>
            <div class="page-title">我的关注</div>
            <div class="page-subtitle">管理您关注的老师</div>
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
          <h2>我的关注列表</h2>
          <p>共关注 <span id="favCount">0</span> 位老师 &nbsp;| &nbsp;<a href="teachers.php" style="color:var(--primary);">去浏览更多 →</a></p>
        </div>

        <div class="teacher-grid" id="favoritesGrid">
          <div class="text-center text-muted" style="padding:50px;grid-column:1/-1;">加载中...</div>
        </div>
      </div>
    </main>
  </div>

  <!-- 教师详情模态框 -->
  <div class="modal-overlay" id="detailModal">
    <div class="modal-box" style="max-width:680px;">
      <div class="modal-header">
        <h3 id="detailTitle">教师详情</h3>
        <button class="close-btn" onclick="closeModal()">×</button>
      </div>
      <div class="modal-body" id="detailContent" style="padding:20px;">
        <div style="text-align:center;">加载中...</div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', loadFavorites);

    function loadFavorites() {
      fetch('api/get_my_favorites.php')
        .then(r => r.json())
        .then(function(data) {
          document.getElementById('favCount').textContent = data.length || 0;
          renderFavorites(data);
        });
    }

    function renderFavorites(data) {
      var grid = document.getElementById('favoritesGrid');
      if (!data || data.length === 0) {
        grid.innerHTML = '<div class="text-center" style="padding:60px;grid-column:1/-1;">' +
          '<div style="font-size:56px;margin-bottom:16px;">⭐</div>' +
          '<h3 style="margin-bottom:8px;">暂无关注的老师</h3>' +
          '<p style="color:var(--gray-500);margin-bottom:16px;">去浏览教师，关注的老师会显示在这里</p>' +
          '<a href="teachers.php" class="btn btn-primary">👨‍🏫 浏览教师</a>' +
        '</div>';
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
            '<button class="btn btn-sm btn-outline" onclick="viewTeacherCourses(' + t.id + ')">📚 课程</button>' +
            '<a class="btn btn-sm btn-outline" href="../teacher/profile_page.php?id=' + t.id + '" target="_blank">🌐 主页</a>' +
            '<button class="btn btn-sm btn-danger" onclick="removeFavorite(' + t.id + ')">⭐ 取消关注</button>' +
          '</div>' +
        '</div>';
      }
      grid.innerHTML = html;
    }

    function viewDetail(id) {
      document.getElementById('detailContent').innerHTML = '<div style="text-align:center;padding:40px;">加载中...</div>';
      document.getElementById('detailModal').classList.add('show');
      fetch('api/get_teacher.php?id=' + id)
        .then(r => r.json())
        .then(function(t) {
          var tags = '';
          if (t.research_area) {
            var areas = t.research_area.split(',');
            for (var j = 0; j < areas.length; j++) {
              var area = areas[j].trim();
              if (area) tags += '<span class="tag">' + escapeHtml(area) + '</span>';
            }
          }
          document.getElementById('detailTitle').textContent = '👨‍🏫 ' + escapeHtml(t.name);
          document.getElementById('detailContent').innerHTML = 
            '<div style="display:flex;gap:20px;margin-bottom:20px;">' +
              '<div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-light));display:flex;align-items:center;justify-content:center;font-size:32px;color:white;flex-shrink:0;">' +
                (t.photo ? '<img src="../../uploads/' + t.photo + '" style="width:100%;height:100%;object-fit:cover;border-radius:50%;" onerror="this.parentElement.innerHTML=\'👨‍🏫\'">' : '👨‍🏫') +
              '</div>' +
              '<div>' +
                '<h2 style="margin:0 0 4px;">' + escapeHtml(t.name) + '</h2>' +
                '<p style="margin:0;color:#666;">' + escapeHtml(t.title || '') + ' | ' + escapeHtml(t.department_name || '') + '</p>' +
              '</div>' +
            '</div>' +
            '<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">' +
              '<div style="padding:12px;background:var(--gray-50);border-radius:var(--radius);"><strong>📍 办公室</strong><br>' + escapeHtml(t.office_location || '-') + '</div>' +
              '<div style="padding:12px;background:var(--gray-50);border-radius:var(--radius);"><strong>📧 邮箱</strong><br>' + escapeHtml(t.email || '-') + '</div>' +
            '</div>' +
            '<div style="margin-bottom:16px;"><strong style="display:block;margin-bottom:8px;">🔬 研究方向</strong><div class="research-area">' + tags + '</div></div>' +
            '<div style="margin-bottom:16px;"><strong>📝 个人简介</strong><p style="color:#555;line-height:1.6;margin-top:4px;">' + escapeHtml(t.introduction || '暂无简介') + '</p></div>' +
            '<button class="btn btn-primary" onclick="viewTeacherCourses(' + t.id + ')">📚 查看课程</button>';
        });
    }

    function viewTeacherCourses(id) {
      fetch('api/get_teacher_courses.php?teacher_id=' + id)
        .then(r => r.json())
        .then(function(courses) {
          if (!courses || courses.length === 0) {
            alert('该老师暂无课程');
            return;
          }
          var list = courses.map(function(c) {
            return '📚 ' + escapeHtml(c.name) + '\n   周' + c.weekday + ' 第' + c.start_section + '-' + c.end_section + '节\n   📍 ' + (c.location || '待定');
          }).join('\n\n');
          alert('📚 课程列表:\n\n' + list);
        });
    }

    function removeFavorite(id) {
      if (!confirm('确定取消关注该老师吗？')) return;
      fetch('api/toggle_favorite.php?teacher_id=' + id, { method: 'POST' })
        .then(r => r.json())
        .then(function(data) {
          alert(data.message);
          if (data.success) loadFavorites();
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
  </script>
  <script src="../../js/app.js"></script>
</body>
</html>