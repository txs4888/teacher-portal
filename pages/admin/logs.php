<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>操作日志 - 教师资料查询系统</title>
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
            <div class="role">🛡️ 管理员</div>
          </div>
        </div>
      </div>
      <nav class="sidebar-nav">
        <div class="nav-section">
          <div class="nav-section-title">系统管理</div>
          <div class="nav-item" data-page="dashboard"><span class="icon">📊</span> 控制台</div>
          <div class="nav-item" data-page="teachers"><span class="icon">👨‍🏫</span> 教师管理</div>
          <div class="nav-item" data-page="courses"><span class="icon">📚</span> 课程管理</div>
          <div class="nav-item" data-page="departments"><span class="icon">🏛️</span> 院系管理</div>
          <div class="nav-item" data-page="users"><span class="icon">👥</span> 用户管理</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">运营</div>
          <div class="nav-item" data-page="announcements"><span class="icon">📢</span> 公告管理</div>
          <div class="nav-item active" data-page="logs"><span class="icon">📋</span> 操作日志</div>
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
          <div class="page-title-icon">📋</div>
          <div>
            <div class="page-title">操作日志</div>
            <div class="page-subtitle">记录所有管理操作</div>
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
          <h2>操作日志</h2>
          <p>记录所有用户在系统中的管理操作</p>
        </div>

        <div class="search-bar">
          <div class="search-input-wrap">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchKeyword" placeholder="搜索操作人/目标..." onkeyup="if(event.keyCode===13)loadLogs()">
          </div>
          <select id="filterAction" class="form-control" style="max-width:150px;" onchange="loadLogs()">
            <option value="">全部操作</option>
            <option value="create">新增</option>
            <option value="update">更新</option>
            <option value="delete">删除</option>
          </select>
          <select id="filterTarget" class="form-control" style="max-width:150px;" onchange="loadLogs()">
            <option value="">全部类型</option>
            <option value="teacher">教师</option>
            <option value="department">院系</option>
            <option value="user">用户</option>
            <option value="course">课程</option>
          </select>
          <button class="btn btn-primary" onclick="loadLogs()">🔍 搜索</button>
        </div>

        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>时间</th>
                    <th>操作人</th>
                    <th>角色</th>
                    <th>操作类型</th>
                    <th>对象类型</th>
                    <th>对象名称</th>
                    <th>IP地址</th>
                  </tr>
                </thead>
                <tbody id="logTable">
                  <tr><td colspan="7" class="text-center text-muted">加载中...</td></tr>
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
      loadLogs();
    });

    function loadLogs(page) {
      currentPage = page || 1;
      var keyword = document.getElementById('searchKeyword').value;
      var action = document.getElementById('filterAction').value;
      var target = document.getElementById('filterTarget').value;
      var params = new URLSearchParams({ page: currentPage, keyword: keyword, action: action, target_type: target });
      fetch('api/get_logs.php?' + params)
        .then(r => r.json())
        .then(function(data) {
          renderLogs(data.data || []);
          renderPagination(data);
        });
    }

    function renderLogs(data) {
      var tbody = document.getElementById('logTable');
      if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">暂无日志</td></tr>';
        return;
      }

      var actionMap = { create: '🟢 新增', update: '🔵 更新', delete: '🔴 删除', upload: '🟡 上传' };
      var targetMap = { teacher: '👨‍🏫 教师', department: '🏛️ 院系', user: '👥 用户', course: '📚 课程' };
      var roleMap = { admin: '🛡️', teacher: '👨‍🏫', student: '🎓' };

      var html = '';
      for (var i = 0; i < data.length; i++) {
        var log = data[i];
        var time = new Date(log.created_at).toLocaleString('zh-CN', { year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit' });
        html += '<tr>' +
          '<td style="white-space:nowrap;font-size:0.85rem;">' + time + '</td>' +
          '<td><strong>' + escapeHtml(log.real_name || log.username) + '</strong><br><span style="font-size:0.75rem;color:var(--gray-500);">' + escapeHtml(log.username) + '</span></td>' +
          '<td>' + (roleMap[log.role] || log.role) + '</td>' +
          '<td><span class="tag" style="background:' + (log.action === 'create' ? 'var(--success)' : log.action === 'update' ? 'var(--primary)' : log.action === 'delete' ? 'var(--danger)' : 'var(--warning)') + ';color:white;">' + (actionMap[log.action] || log.action) + '</span></td>' +
          '<td>' + (targetMap[log.target_type] || log.target_type) + '</td>' +
          '<td>' + escapeHtml(log.target_name || '-') + '</td>' +
          '<td style="font-size:0.8rem;color:var(--gray-600);">' + escapeHtml(log.ip_address || '-') + '</td>' +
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
      if (currentPage > 1) html += '<button class="btn btn-sm btn-outline" onclick="loadLogs(' + (currentPage - 1) + ')">‹ 上一页</button> ';
      html += '<span style="padding:0 12px;line-height:32px;">第 ' + data.page + ' / ' + totalPages + ' 页，共 ' + data.total + ' 条</span>';
      if (currentPage < totalPages) html += ' <button class="btn btn-sm btn-outline" onclick="loadLogs(' + (currentPage + 1) + ')">下一页 ›</button>';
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