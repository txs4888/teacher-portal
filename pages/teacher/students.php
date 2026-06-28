<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>关注我的学生 - 教师资料查询系统</title>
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
          <div class="nav-item active" data-page="students"><span class="icon">👥</span> 关注我的学生</div>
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
        <button class="toggle-sidebar" onclick="toggleSidebar()">☰</button>
        <div class="page-title-wrap">
          <div class="page-title-icon">👥</div>
          <div>
            <div class="page-title">关注我的学生</div>
            <div class="page-subtitle">查看关注了您的学生列表</div>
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
          <h2>关注我的学生</h2>
          <p>共有 <span id="totalCount">0</span> 名学生关注了您</p>
        </div>

        <div class="search-bar">
          <div class="search-input-wrap">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchKeyword" placeholder="搜索学生姓名/邮箱..." onkeyup="if(event.keyCode===13)loadStudents()">
          </div>
          <button class="btn btn-primary" onclick="loadStudents()">🔍 搜索</button>
        </div>

        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>学生</th>
                    <th>用户名</th>
                    <th>邮箱</th>
                    <th>手机</th>
                    <th>关注备注</th>
                    <th>关注时间</th>
                  </tr>
                </thead>
                <tbody id="studentTable">
                  <tr><td colspan="6" class="text-center text-muted">加载中...</td></tr>
                </tbody>
              </table>
            </div>
            <div class="pagination-wrap" id="pagination" style="margin-top:16px;"></div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
    var currentPage = 1;

    document.addEventListener('DOMContentLoaded', function() {
      loadStudents();
    });

    function loadStudents(page) {
      currentPage = page || 1;
      var keyword = document.getElementById('searchKeyword').value;
      var params = new URLSearchParams({ page: currentPage, keyword: keyword });
      fetch('api/get_my_students.php?' + params)
        .then(r => r.json())
        .then(function(data) {
          document.getElementById('totalCount').textContent = data.total || 0;
          renderStudents(data.data || []);
          renderPagination(data);
        });
    }

    function renderStudents(data) {
      var tbody = document.getElementById('studentTable');
      if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">暂无学生关注</td></tr>';
        return;
      }
      var html = '';
      for (var i = 0; i < data.length; i++) {
        var s = data[i];
        var time = new Date(s.created_at).toLocaleString('zh-CN', { year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit' });
        html += '<tr>' +
          '<td><strong>' + escapeHtml(s.real_name) + '</strong></td>' +
          '<td>' + escapeHtml(s.username) + '</td>' +
          '<td>' + escapeHtml(s.email || '-') + '</td>' +
          '<td>' + escapeHtml(s.phone || '-') + '</td>' +
          '<td>' + escapeHtml(s.remark || '<span style="color:var(--gray-400);">无</span>') + '</td>' +
          '<td style="font-size:0.85rem;color:var(--gray-600);">' + time + '</td>' +
        '</tr>';
      }
      tbody.innerHTML = html;
    }

    function renderPagination(data) {
      var wrap = document.getElementById('pagination');
      if (!data || data.total <= data.limit) {
        wrap.innerHTML = '';
        return;
      }
      var totalPages = Math.ceil(data.total / data.limit);
      var html = '';
      if (currentPage > 1) html += '<button class="btn btn-sm btn-outline" onclick="loadStudents(' + (currentPage - 1) + ')">‹ 上一页</button> ';
      html += '<span style="padding:0 12px;line-height:32px;">第 ' + data.page + ' / ' + totalPages + ' 页，共 ' + data.total + ' 条</span>';
      if (currentPage < totalPages) html += ' <button class="btn btn-sm btn-outline" onclick="loadStudents(' + (currentPage + 1) + ')">下一页 ›</button>';
      wrap.innerHTML = html;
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