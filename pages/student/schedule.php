<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>我的课程表 - 教师资料查询系统</title>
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
          <div class="nav-item" data-page="search"><span class="icon">🔍</span> 搜索教师</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">我的</div>
          <div class="nav-item" data-page="favorites"><span class="icon">⭐</span> 我的关注</div>
          <div class="nav-item active" data-page="schedule"><span class="icon">📅</span> 课程表</div>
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
          <div class="page-title-icon">📅</div>
          <div>
            <div class="page-title">我的课程表</div>
            <div class="page-subtitle">查看所有课程的周课表</div>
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
          <h2>我的课程表</h2>
          <p id="courseCount">加载中...</p>
        </div>

        <div class="card">
          <div class="card-body" style="padding:0;">
n            <div class="table-responsive">
              <table class="schedule-table" id="scheduleTable" style="width:100%;border-collapse:collapse;">
                <thead>
                  <tr>
                    <th style="min-width:60px;">时间</th>
                    <th>周一</th>
                    <th>周二</th>
                    <th>周三</th>
                    <th>周四</th>
                    <th>周五</th>
                    <th>周六</th>
                    <th>周日</th>
                  </tr>
                </thead>
                <tbody id="scheduleBody">
                  <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--gray-400);">加载中...</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="card" style="margin-top:20px;">
          <div class="card-header"><h3>📋 课程列表</h3></div>
          <div class="card-body" id="courseList">
            <div class="text-center text-muted">加载中...</div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
    var allCourses = [];

    document.addEventListener('DOMContentLoaded', function() {
      loadAllCourses();
    });

    function loadAllCourses() {
      fetch('api/get_all_courses.php')
        .then(r => r.json())
        .then(function(data) {
          allCourses = data;
          document.getElementById('courseCount').textContent = '共 ' + data.length + ' 门课程';
          renderSchedule(data);
          renderCourseList(data);
        });
    }

    function renderSchedule(courses) {
      var tbody = document.getElementById('scheduleBody');
      if (courses.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;padding:40px;color:var(--gray-400);">暂无课程</td></tr>';
        return;
      }

      var sections = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];
      var days = [1, 2, 3, 4, 5, 6, 7];

      var grid = {};
      for (var s = 0; s < sections.length; s++) {
        var sec = sections[s];
        grid[sec] = {};
        for (var d = 0; d < days.length; d++) {
          grid[sec][days[d]] = [];
        }
      }

      for (var i = 0; i < courses.length; i++) {
        var c = courses[i];
        var secKey = c.weekday + '_' + c.start_section + '_' + c.end_section;
        for (var s2 = c.start_section; s2 <= c.end_section; s2++) {
          if (grid[s2]) {
            grid[s2][c.weekday].push(c);
          }
        }
      }

      var html = '';
      for (var si = 0; si < sections.length; si++) {
        var sec2 = sections[si];
        html += '<tr>';
        html += '<td class="time-cell" style="padding:8px 4px;text-align:center;font-size:0.8rem;color:#888;white-space:nowrap;background:var(--gray-50);border-bottom:1px solid var(--gray-100);">第' + sec2 + '节</td>';
        for (var di = 0; di < days.length; di++) {
          var day = days[di];
          var coursesInCell = grid[sec2][day];
          html += '<td style="padding:4px;vertical-align:top;border-bottom:1px solid var(--gray-100);border-left:1px solid var(--gray-100);">';
          if (coursesInCell && coursesInCell.length > 0) {
            for (var ci = 0; ci < coursesInCell.length; ci++) {
              var c2 = coursesInCell[ci];
              var bgColor = getCourseColor(c2.id);
              var isStart = (c2.start_section === sec2);
              if (isStart) {
                var spanRows = c2.end_section - c2.start_section + 1;
                html += '<div class="course-cell" style="background:' + bgColor + ';color:white;padding:4px 6px;border-radius:6px;font-size:0.78rem;cursor:pointer;box-shadow:0 1px 3px rgba(0,0,0,0.15);margin-bottom:2px;min-height:44px;" onclick="showCourseInfo(' + c2.id + ')" title="' + escapeHtml(c2.name) + '">' +
                  '<strong style="display:block;font-size:0.82rem;">' + escapeHtml(c2.name) + '</strong>' +
                  '<span style="font-size:0.7rem;opacity:0.9;">' + escapeHtml(c2.teacher_name || '') + '</span><br>' +
                  '<span style="font-size:0.7rem;opacity:0.85;">📍' + escapeHtml(c2.location || '待定') + '</span>' +
                '</div>';
              }
            }
          }
          html += '</td>';
        }
        html += '</tr>';
      }
      tbody.innerHTML = html;
    }

    function getCourseColor(id) {
      var colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#06b6d4', '#84cc16'];
      return colors[id % colors.length];
    }

    function renderCourseList(courses) {
      var container = document.getElementById('courseList');
      if (!courses || courses.length === 0) {
        container.innerHTML = '<div class="text-center text-muted">暂无课程</div>';
        return;
      }
      var html = '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:12px;">';
      for (var i = 0; i < courses.length; i++) {
        var c = courses[i];
        var color = getCourseColor(c.id);
        html += '<div style="padding:14px;border-radius:var(--radius);border-left:4px solid ' + color + ';background:var(--gray-50);cursor:pointer;" onclick="showCourseInfo(' + c.id + ')">' +
          '<div style="font-weight:600;margin-bottom:6px;">' + escapeHtml(c.name) + ' <span style="font-size:0.75rem;font-weight:normal;color:#888;">' + escapeHtml(c.code || '') + '</span></div>' +
          '<div style="font-size:0.82rem;color:#555;">👨‍🏫 ' + escapeHtml(c.teacher_name || '-') + '</div>' +
          '<div style="font-size:0.82rem;color:#555;">⏰ 周' + c.weekday + ' 第' + c.start_section + '-' + c.end_section + '节</div>' +
          '<div style="font-size:0.82rem;color:#555;">📍 ' + escapeHtml(c.location || '待定') + ' &nbsp; 👥 ' + (c.current_count || 0) + '/' + (c.capacity || '∞') + '</div>' +
        '</div>';
      }
      html += '</div>';
      container.innerHTML = html;
    }

    function showCourseInfo(id) {
      for (var i = 0; i < allCourses.length; i++) {
        if (allCourses[i].id === id) {
          var c = allCourses[i];
          alert(
            '📚 ' + c.name + '\n' +
            '━━━━━━━━━━━━━━━━\n' +
            '📖 课程代码: ' + (c.code || '-') + '\n' +
            '👨‍🏫 授课教师: ' + (c.teacher_name || '-') + '\n' +
            '📐 学分: ' + (c.credit || '-') + '\n' +
            '📅 学期: ' + (c.semester || '-') + '\n' +
            '⏰ 时间: 周' + c.weekday + ' 第' + c.start_section + '-' + c.end_section + '节\n' +
            '📍 地点: ' + (c.location || '待定') + '\n' +
            '👥 容量: ' + (c.current_count || 0) + '/' + (c.capacity || '∞') + ' 人\n' +
            '━━━━━━━━━━━━━━━━\n' +
            '📝 简介: ' + (c.description || '暂无')
          );
          return;
        }
      }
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