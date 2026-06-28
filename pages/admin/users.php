<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>用户管理 - 教师资料查询系统</title>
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
          <div class="nav-item active" data-page="users"><span class="icon">👥</span> 用户管理</div>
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
          <div class="page-title-icon">👥</div>
          <div>
            <div class="page-title">用户管理</div>
            <div class="page-subtitle">管理系统中的所有用户账号</div>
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
          <h2>用户列表</h2>
          <p>管理系统中的所有用户账号</p>
        </div>

        <div class="search-bar">
          <div class="search-input-wrap">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchKeyword" placeholder="搜索用户名/姓名..." onkeyup="if(event.keyCode===13)loadUsers()">
          </div>
          <select id="filterRole" class="form-control" style="max-width:150px;" onchange="loadUsers()">
            <option value="">全部角色</option>
            <option value="admin">管理员</option>
            <option value="teacher">教师</option>
            <option value="student">学生</option>
          </select>
          <select id="filterStatus" class="form-control" style="max-width:150px;" onchange="loadUsers()">
            <option value="">全部状态</option>
            <option value="0">待审核</option>
            <option value="1">已激活</option>
          </select>
          <button class="btn btn-primary" onclick="loadUsers()">🔍 搜索</button>
          <button class="btn btn-success" onclick="showAddModal()">➕ 新增用户</button>
        </div>

        <!-- 待审核提示横幅 -->
        <div id="pendingBanner" class="alert alert-warning" style="display:none;margin-bottom:16px;background:linear-gradient(135deg,#fef3c7 0%,#fde68a 100%);border-left:4px solid #f59e0b;padding:14px 18px;border-radius:8px;display:none;align-items:center;gap:12px;">
          <span style="font-size:24px;">⏳</span>
          <div style="flex:1;">
            <div style="font-weight:700;color:#92400e;margin-bottom:2px;">有 <span id="pendingCountNum">0</span> 个账号等待审核</div>
            <div style="font-size:13px;color:#a16207;">点击下方「通过审核」可一键启用，或使用左侧「待审核」筛选查看全部。</div>
          </div>
          <button class="btn btn-sm btn-warning" onclick="filterPendingOnly()">查看待审核</button>
        </div>

        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>用户名</th>
                    <th>姓名</th>
                    <th>角色</th>
                    <th>邮箱</th>
                    <th>手机</th>
                    <th>状态</th>
                    <th>操作</th>
                  </tr>
                </thead>
                <tbody id="userTable">
                  <tr><td colspan="8" class="text-center text-muted">加载中...</td></tr>
                </tbody>
              </table>
            </div>
            <div class="pagination-wrap" id="pagination"></div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- 用户模态框 -->
  <div class="modal-overlay" id="userModal">
    <div class="modal-box" style="max-width:500px;">
      <div class="modal-header">
        <h3 id="modalTitle">新增用户</h3>
        <button class="close-btn" onclick="closeModal()">×</button>
      </div>
      <div class="modal-body">
        <form id="userForm">
          <input type="hidden" id="userId">
          <div class="form-group">
            <label for="username">用户名 *</label>
            <input type="text" id="username" class="form-control" required placeholder="登录用户名">
          </div>
          <div class="form-group">
            <label for="realName">姓名 *</label>
            <input type="text" id="realName" class="form-control" required placeholder="真实姓名">
          </div>
          <div class="form-group">
            <label for="role">角色 *</label>
            <select id="role" class="form-control" required onchange="onRoleChange()">
              <option value="">请选择角色</option>
              <option value="admin">管理员</option>
              <option value="teacher">教师</option>
              <option value="student">学生</option>
            </select>
          </div>
          <div class="form-group">
            <label for="password">密码 <span id="passwordHint" style="color:var(--gray-500);font-weight:normal;">（留空则不修改）</span></label>
            <input type="password" id="password" class="form-control" placeholder="请输入密码">
          </div>
          <div class="form-group">
            <label for="email">邮箱</label>
            <input type="email" id="email" class="form-control" placeholder="email@example.com">
          </div>
          <div class="form-group">
            <label for="phone">手机</label>
            <input type="text" id="phone" class="form-control" placeholder="手机号码">
          </div>
          <div class="form-group">
            <label for="status">账号状态</label>
            <select id="status" class="form-control">
              <option value="1">✅ 已激活（允许登录）</option>
              <option value="0">⏳ 待审核/禁用（不允许登录）</option>
            </select>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal()">取消</button>
        <button class="btn btn-primary" onclick="saveUser()">保存</button>
      </div>
    </div>
  </div>

  <script>
    var currentPage = 1;

    document.addEventListener('DOMContentLoaded', function() {
      loadUsers();
    });

    function onRoleChange() {
      var role = document.getElementById('role').value;
      var hint = document.getElementById('passwordHint');
      if (hint) {
        hint.textContent = role ? '（留空则不修改）' : '';
      }
    }

    function loadUsers(page) {
      currentPage = page || 1;
      var keyword = document.getElementById('searchKeyword').value;
      var role = document.getElementById('filterRole').value;
      var params = new URLSearchParams({ page: currentPage, keyword: keyword, role: role });
      fetch('api/get_users.php?' + params)
        .then(r => r.json())
        .then(function(data) {
          if (data && data.error) {
            var tbody = document.getElementById('userTable');
            if (tbody) tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger">⚠️ ' + escapeHtml((data.message || data.error) + (data.db_error ? '（' + data.db_error + '）' : '')) + '<br><small>请检查 config.php 中数据库账号密码，或访问 /check.php 自检</small></td></tr>';
            return;
          }
          renderUsers(data.data || []);
          renderPagination(data);
        })
        .catch(function(err) {
          var tbody = document.getElementById('userTable');
          if (tbody) tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger">⚠️ 加载失败：' + escapeHtml(err.message) + '</td></tr>';
        });
    }

    function renderUsers(data) {
      var tbody = document.getElementById('userTable');
      if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">暂无用户</td></tr>';
        return;
      }
      var roleMap = { admin: '🛡️ 管理员', teacher: '👨‍🏫 教师', student: '🎓 学生' };
      var html = '';
      for (var i = 0; i < data.length; i++) {
        var u = data[i];
        html += '<tr>' +
          '<td>' + u.id + '</td>' +
          '<td><strong>' + escapeHtml(u.username) + '</strong></td>' +
          '<td>' + escapeHtml(u.real_name) + '</td>' +
          '<td>' + (roleMap[u.role] || u.role) + '</td>' +
          '<td>' + escapeHtml(u.email || '-') + '</td>' +
          '<td>' + escapeHtml(u.phone || '-') + '</td>' +
          '<td><span class="tag" style="background:' + (u.status == 1 ? 'var(--success)' : 'var(--gray-300)') + ';color:white;">' + (u.status == 1 ? '正常' : '禁用') + '</span></td>' +
          '<td>' +
            '<button class="btn btn-sm btn-primary" onclick="editUser(' + u.id + ')">✏️ 编辑</button>' +
            '<button class="btn btn-sm btn-outline" onclick="deleteUser(' + u.id + ')" ' + (u.id == <?php echo $_SESSION['user_id']; ?> ? 'disabled title="不能删除自己"' : '') + '>🗑️ 删除</button>' +
          '</td>' +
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
      for (var p = 1; p <= totalPages; p++) {
        html += '<button class="btn btn-sm ' + (p === data.page ? 'btn-primary' : 'btn-outline') + '" onclick="loadUsers(' + p + ')">' + p + '</button> ';
      }
      wrap.innerHTML = html;
    }

    function showAddModal() {
      document.getElementById('userId').value = '';
      document.getElementById('userForm').reset();
      document.getElementById('modalTitle').textContent = '新增用户';
      document.getElementById('userModal').classList.add('show');
    }

    function editUser(id) {
      fetch('api/get_user.php?id=' + id)
        .then(r => r.json())
        .then(function(u) {
          document.getElementById('userId').value = u.id;
          document.getElementById('username').value = u.username || '';
          document.getElementById('realName').value = u.real_name || '';
          document.getElementById('role').value = u.role || '';
          document.getElementById('email').value = u.email || '';
          document.getElementById('phone').value = u.phone || '';
          document.getElementById('modalTitle').textContent = '编辑用户';
          document.getElementById('userModal').classList.add('show');
        });
    }

    function saveUser() {
      var username = document.getElementById('username').value.trim();
      var realName = document.getElementById('realName').value.trim();
      var role = document.getElementById('role').value;
      if (!username || !realName || !role) {
        alert('用户名、姓名、角色不能为空');
        return;
      }

      var formData = new FormData();
      formData.append('id', document.getElementById('userId').value);
      formData.append('username', username);
      formData.append('real_name', realName);
      formData.append('role', role);
      var pw = document.getElementById('password').value;
      if (pw) formData.append('password', pw);
      formData.append('email', document.getElementById('email').value);
      formData.append('phone', document.getElementById('phone').value);

      fetch('api/save_user.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(function(data) {
          alert(data.message);
          if (data.success) { closeModal(); loadUsers(currentPage); }
        });
    }

    function deleteUser(id) {
      if (!confirm('确定删除该用户吗？')) return;
      fetch('api/delete_user.php?id=' + id, { method: 'POST' })
        .then(r => r.json())
        .then(function(data) {
          alert(data.message);
          if (data.success) loadUsers(currentPage);
        });
    }

    function closeModal() {
      document.getElementById('userModal').classList.remove('show');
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