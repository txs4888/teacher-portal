<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>院系管理 - 教师资料查询系统</title>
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
          <div class="nav-item active" data-page="departments"><span class="icon">🏛️</span> 院系管理</div>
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
          <div class="page-title-icon">🏛️</div>
          <div>
            <div class="page-title">院系管理</div>
            <div class="page-subtitle">管理系统中的所有院系</div>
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
          <h2>院系列表</h2>
          <p>管理系统中的所有院系信息</p>
        </div>

        <div class="search-bar">
          <div class="search-input-wrap">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchKeyword" placeholder="搜索院系名称..." onkeyup="if(event.keyCode===13)loadDepartments()">
          </div>
          <button class="btn btn-primary" onclick="loadDepartments()">🔍 搜索</button>
          <button class="btn btn-success" onclick="showAddModal()">➕ 新增院系</button>
        </div>

        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>院系名称</th>
                    <th>代码</th>
                    <th>描述</th>
                    <th>排序</th>
                    <th>操作</th>
                  </tr>
                </thead>
                <tbody id="deptTable">
                  <tr><td colspan="6" class="text-center text-muted">加载中...</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- 院系模态框 -->
  <div class="modal-overlay" id="deptModal">
    <div class="modal-box" style="max-width:500px;">
      <div class="modal-header">
        <h3 id="modalTitle">新增院系</h3>
        <button class="close-btn" onclick="closeModal()">×</button>
      </div>
      <div class="modal-body">
        <form id="deptForm">
          <input type="hidden" id="deptId">
          <div class="form-group">
            <label for="name">院系名称 *</label>
            <input type="text" id="name" class="form-control" required placeholder="请输入院系名称">
          </div>
          <div class="form-group">
            <label for="code">院系代码</label>
            <input type="text" id="code" class="form-control" placeholder="如：CS">
          </div>
          <div class="form-group">
            <label for="description">描述</label>
            <input type="text" id="description" class="form-control" placeholder="院系简介">
          </div>
          <div class="form-group">
            <label for="sortOrder">排序</label>
            <input type="number" id="sortOrder" class="form-control" min="0" placeholder="数字越小越靠前">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal()">取消</button>
        <button class="btn btn-primary" onclick="saveDepartment()">保存</button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      loadDepartments();
    });

    function loadDepartments() {
      var keyword = document.getElementById('searchKeyword').value;
      var params = new URLSearchParams({ keyword: keyword });
      fetch('api/get_departments.php?' + params)
        .then(r => r.json())
        .then(function(data) {
          if (data && data.error) {
            var tbody = document.getElementById('deptTable');
            if (tbody) tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">⚠️ ' + escapeHtml((data.message || data.error) + (data.db_error ? '（' + data.db_error + '）' : '')) + '<br><small>请检查 config.php 中数据库账号密码，或访问 /check.php 自检</small></td></tr>';
            return;
          }
          renderDepartments(data);
        })
        .catch(function(err) {
          var tbody = document.getElementById('deptTable');
          if (tbody) tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">⚠️ 加载失败：' + escapeHtml(err.message) + '</td></tr>';
        });
    }

    function renderDepartments(data) {
      var tbody = document.getElementById('deptTable');
      if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">暂无院系</td></tr>';
        return;
      }
      var html = '';
      for (var i = 0; i < data.length; i++) {
        var d = data[i];
        html += '<tr>' +
          '<td>' + d.id + '</td>' +
          '<td><strong>' + escapeHtml(d.name) + '</strong></td>' +
          '<td>' + escapeHtml(d.code || '-') + '</td>' +
          '<td>' + escapeHtml(d.description || '-') + '</td>' +
          '<td>' + (d.sort_order || 0) + '</td>' +
          '<td>' +
            '<button class="btn btn-sm btn-primary" onclick="editDept(' + d.id + ')">✏️ 编辑</button>' +
            '<button class="btn btn-sm btn-outline" onclick="deleteDept(' + d.id + ')">🗑️ 删除</button>' +
          '</td>' +
        '</tr>';
      }
      tbody.innerHTML = html;
    }

    function showAddModal() {
      document.getElementById('deptId').value = '';
      document.getElementById('deptForm').reset();
      document.getElementById('modalTitle').textContent = '新增院系';
      document.getElementById('deptModal').classList.add('show');
    }

    function editDept(id) {
      fetch('api/get_department.php?id=' + id)
        .then(r => r.json())
        .then(function(d) {
          document.getElementById('deptId').value = d.id;
          document.getElementById('name').value = d.name || '';
          document.getElementById('code').value = d.code || '';
          document.getElementById('description').value = d.description || '';
          document.getElementById('sortOrder').value = d.sort_order || 0;
          document.getElementById('modalTitle').textContent = '编辑院系';
          document.getElementById('deptModal').classList.add('show');
        });
    }

    function saveDepartment() {
      var name = document.getElementById('name').value.trim();
      if (!name) { alert('请输入院系名称'); return; }

      var formData = new FormData();
      formData.append('id', document.getElementById('deptId').value);
      formData.append('name', name);
      formData.append('code', document.getElementById('code').value);
      formData.append('description', document.getElementById('description').value);
      formData.append('sort_order', document.getElementById('sortOrder').value);

      fetch('api/save_department.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(function(data) {
          alert(data.message);
          if (data.success) { closeModal(); loadDepartments(); }
        });
    }

    function deleteDept(id) {
      if (!confirm('确定删除该院系吗？')) return;
      fetch('api/delete_department.php?id=' + id)
        .then(r => r.json())
        .then(function(data) {
          alert(data.message);
          if (data.success) loadDepartments();
        });
    }

    function closeModal() {
      document.getElementById('deptModal').classList.remove('show');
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