<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>课程管理 - 教师资料查询系统</title>
  <link rel="stylesheet" href="../../css/style.css?v=20260608">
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
          <div class="nav-item active" data-page="courses"><span class="icon">📚</span> 课程管理</div>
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
          <div class="page-title-icon">📚</div>
          <div>
            <div class="page-title">课程管理</div>
            <div class="page-subtitle">管理系统中的所有课程信息</div>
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
          <h2>课程列表</h2>
          <p>管理系统中的所有课程信息 | 共 <span id="totalCourses">0</span> 门</p>
        </div>

        <div class="search-bar">
          <div class="search-input-wrap">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchKeyword" placeholder="搜索课程名称..." onkeyup="if(event.keyCode===13)loadCourses()">
          </div>
          <select id="filterTeacher" class="form-control" style="max-width:180px;" onchange="loadCourses()">
            <option value="">全部教师</option>
          </select>
          <button class="btn btn-primary" onclick="loadCourses()">🔍 搜索</button>
          <button class="btn btn-success" onclick="showAddModal()">➕ 新增课程</button>
        </div>

        <div class="card">
          <div class="card-body" style="padding:0;">
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>课程名称</th>
                    <th>代码</th>
                    <th>授课教师</th>
                    <th>时间地点</th>
                    <th>学分</th>
                    <th>容量</th>
                    <th>操作</th>
                  </tr>
                </thead>
                <tbody id="courseTable">
                  <tr><td colspan="8" class="text-center text-muted">加载中...</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="pagination-wrap" id="coursePagination"></div>
      </div>
    </main>
  </div>

  <div class="modal-overlay" id="courseModal">
    <div class="modal-box" style="max-width:640px;">
      <div class="modal-header">
        <h3 id="modalTitle">新增课程</h3>
        <button class="close-btn" onclick="closeModal()">×</button>
      </div>
      <div class="modal-body">
        <form id="courseForm">
          <input type="hidden" id="courseId">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div class="form-group">
              <label for="name">课程名称 *</label>
              <input type="text" id="name" class="form-control" required placeholder="请输入课程名称">
            </div>
            <div class="form-group">
              <label for="code">课程代码</label>
              <input type="text" id="code" class="form-control" placeholder="如：CS301">
            </div>
            <div class="form-group">
              <label for="teacherId">授课教师 *</label>
              <select id="teacherId" class="form-control" required>
                <option value="">请选择教师</option>
              </select>
            </div>
            <div class="form-group">
              <label for="credit">学分</label>
              <input type="number" id="credit" class="form-control" step="0.5" min="0" max="10" placeholder="如：3">
            </div>
            <div class="form-group">
              <label for="semester">学期</label>
              <input type="text" id="semester" class="form-control" placeholder="如：2024-1">
            </div>
            <div class="form-group">
              <label for="capacity">容量</label>
              <input type="number" id="capacity" class="form-control" min="1" placeholder="如：100">
            </div>
            <div class="form-group">
              <label for="weekday">星期</label>
              <select id="weekday" class="form-control">
                <option value="">请选择</option>
                <option value="1">周一</option>
                <option value="2">周二</option>
                <option value="3">周三</option>
                <option value="4">周四</option>
                <option value="5">周五</option>
                <option value="6">周六</option>
                <option value="7">周日</option>
              </select>
            </div>
            <div class="form-group">
              <label for="location">上课地点</label>
              <input type="text" id="location" class="form-control" placeholder="如：教学楼A栋101">
            </div>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div class="form-group">
              <label for="startSection">开始节次</label>
              <input type="number" id="startSection" class="form-control" min="1" max="12" placeholder="1-12">
            </div>
            <div class="form-group">
              <label for="endSection">结束节次</label>
              <input type="number" id="endSection" class="form-control" min="1" max="12" placeholder="1-12">
            </div>
          </div>
          <div class="form-group">
            <label for="description">课程简介</label>
            <textarea id="description" class="form-control" rows="2" placeholder="请输入课程简介"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal()">取消</button>
        <button class="btn btn-primary" onclick="saveCourse()">保存</button>
      </div>
    </div>
  </div>

  <script>
    var currentPage = 1;
    var totalCount = 0;

    document.addEventListener('DOMContentLoaded', function() {
      loadTeachers();
      loadCourses();
    });

    function loadTeachers() {
      fetch('api/get_teachers.php?limit=100')
        .then(function(r) {
          if (!r.ok) throw new Error('网络错误: ' + r.status);
          return r.json();
        })
        .then(function(data) {
          if (data && data.error) {
            showFatal('教师列表加载失败：' + (data.message || data.error) + (data.db_error ? '（' + data.db_error + '）' : ''));
            document.getElementById('filterTeacher').innerHTML = '<option value="">加载失败</option>';
            document.getElementById('teacherId').innerHTML = '<option value="">加载失败</option>';
            return;
          }
          var options = '<option value="">全部教师</option>';
          for (var i = 0; i < data.length; i++) {
            options += '<option value="' + data[i].id + '">' + escapeHtml(data[i].name) + '</option>';
          }
          document.getElementById('filterTeacher').innerHTML = options;
          
          var teacherOptions = '<option value="">请选择教师</option>';
          for (var i = 0; i < data.length; i++) {
            teacherOptions += '<option value="' + data[i].id + '">' + escapeHtml(data[i].name) + ' (' + escapeHtml(data[i].title || '') + ')</option>';
          }
          document.getElementById('teacherId').innerHTML = teacherOptions;
        })
        .catch(function(err) {
          document.getElementById('filterTeacher').innerHTML = '<option value="">加载失败</option>';
          document.getElementById('teacherId').innerHTML = '<option value="">加载失败</option>';
        });
    }

    function loadCourses(page) {
      currentPage = page || 1;
      var keyword = document.getElementById('searchKeyword').value;
      var teacherId = document.getElementById('filterTeacher').value;
      var params = new URLSearchParams({ page: currentPage, keyword: keyword, teacher_id: teacherId });
      fetch('api/get_courses.php?' + params)
        .then(function(r) {
          if (!r.ok) throw new Error('网络错误: ' + r.status);
          return r.json();
        })
        .then(function(data) {
          if (data && data.error) {
            var detail = (data.message || data.error) + (data.db_error ? '（' + data.db_error + '）' : '');
            document.getElementById('courseTable').innerHTML = '<tr><td colspan="8" class="text-center text-danger">加载失败: ' + escapeHtml(detail) + '<br><small>请检查 config.php 或运行 /check.php 自检</small></td></tr>';
            return;
          }
          document.getElementById('totalCourses').textContent = data.total || (data.data ? data.data.length : 0);
          totalCount = data.total || 0;
          renderCourses(data.data || []);
          renderPagination();
        })
        .catch(function(err) {
          document.getElementById('courseTable').innerHTML = '<tr><td colspan="8" class="text-center text-danger">加载失败: ' + escapeHtml(err.message) + '</td></tr>';
        });
    }

    function renderCourses(data) {
      var tbody = document.getElementById('courseTable');
      if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">暂无课程</td></tr>';
        return;
      }
      var weekdays = ['', '周一', '周二', '周三', '周四', '周五', '周六', '周日'];
      var html = '';
      for (var i = 0; i < data.length; i++) {
        var c = data[i];
        var timeStr = c.weekday ? weekdays[c.weekday] + ' 第' + c.start_section + '-' + c.end_section + '节' : '-';
        html += '<tr>' +
          '<td>' + c.id + '</td>' +
          '<td><strong>' + escapeHtml(c.name) + '</strong></td>' +
          '<td><span style="background:var(--gray-100);padding:2px 8px;border-radius:4px;font-size:0.8rem;">' + escapeHtml(c.code || '-') + '</span></td>' +
          '<td>' + escapeHtml(c.teacher_name || '-') + '</td>' +
          '<td>' + timeStr + '<br><span style="font-size:0.8rem;color:#888;">📍 ' + escapeHtml(c.location || '-') + '</span></td>' +
          '<td>' + (c.credit || '-') + '</td>' +
          '<td><span class="tag" style="background:' + (c.current_count >= c.capacity ? 'var(--danger)' : 'var(--success)') + ';color:white;">' + (c.current_count || 0) + '/' + (c.capacity || '∞') + '</span></td>' +
          '<td>' +
            '<button class="btn btn-sm btn-primary" onclick="editCourse(' + c.id + ')">✏️ 编辑</button>' +
            '<button class="btn btn-sm btn-outline" onclick="deleteCourse(' + c.id + ')">🗑️ 删除</button>' +
          '</td>' +
        '</tr>';
      }
      tbody.innerHTML = html;
    }

    function showAddModal() {
      document.getElementById('courseId').value = '';
      document.getElementById('courseForm').reset();
      document.getElementById('modalTitle').textContent = '新增课程';
      document.getElementById('courseModal').classList.add('show');
    }

    function renderPagination() {
      var wrap = document.getElementById('coursePagination');
      var limit = 25;
      var totalPages = Math.ceil(totalCount / limit) || 1;
      if (totalPages <= 1) { wrap.innerHTML = ''; return; }
      var html = '<div class="pagination">';
      html += '<span class="page-info">共 ' + totalCount + ' 条，第 ' + currentPage + '/' + totalPages + ' 页</span>';
      html += '<button class="page-btn" onclick="loadCourses(' + Math.max(1, currentPage - 1) + ')" ' + (currentPage <= 1 ? 'disabled' : '') + '>上一页</button>';
      var start = Math.max(1, currentPage - 2);
      var end = Math.min(totalPages, currentPage + 2);
      if (start > 1) { html += '<button class="page-btn" onclick="loadCourses(1)">1</button>'; if (start > 2) html += '<span class="page-ellipsis">...</span>'; }
      for (var p = start; p <= end; p++) {
        html += '<button class="page-btn ' + (p === currentPage ? 'active' : '') + '" onclick="loadCourses(' + p + ')">' + p + '</button>';
      }
      if (end < totalPages) { if (end < totalPages - 1) html += '<span class="page-ellipsis">...</span>'; html += '<button class="page-btn" onclick="loadCourses(' + totalPages + ')">' + totalPages + '</button>'; }
      html += '<button class="page-btn" onclick="loadCourses(' + Math.min(totalPages, currentPage + 1) + ')" ' + (currentPage >= totalPages ? 'disabled' : '') + '>下一页</button>';
      html += '</div>';
      wrap.innerHTML = html;
    }

    function editCourse(id) {
      fetch('api/get_course.php?id=' + id)
        .then(function(r) {
          if (!r.ok) throw new Error('网络错误: ' + r.status);
          return r.json();
        })
        .then(function(c) {
          if (c.error) {
            alert('加载课程信息失败: ' + c.error);
            return;
          }
          document.getElementById('courseId').value = c.id;
          document.getElementById('name').value = c.name || '';
          document.getElementById('code').value = c.code || '';
          document.getElementById('teacherId').value = c.teacher_id || '';
          document.getElementById('credit').value = c.credit || '';
          document.getElementById('semester').value = c.semester || '';
          document.getElementById('capacity').value = c.capacity || '';
          document.getElementById('weekday').value = c.weekday || '';
          document.getElementById('location').value = c.location || '';
          document.getElementById('startSection').value = c.start_section || '';
          document.getElementById('endSection').value = c.end_section || '';
          document.getElementById('description').value = c.description || '';
          document.getElementById('modalTitle').textContent = '编辑课程';
          document.getElementById('courseModal').classList.add('show');
        })
        .catch(function(err) {
          alert('加载课程信息失败: ' + err.message);
        });
    }

    function saveCourse() {
      var formData = new FormData();
      formData.append('id', document.getElementById('courseId').value);
      formData.append('name', document.getElementById('name').value.trim());
      formData.append('code', document.getElementById('code').value);
      formData.append('teacher_id', document.getElementById('teacherId').value);
      formData.append('credit', document.getElementById('credit').value);
      formData.append('semester', document.getElementById('semester').value);
      formData.append('capacity', document.getElementById('capacity').value);
      formData.append('weekday', document.getElementById('weekday').value);
      formData.append('location', document.getElementById('location').value);
      formData.append('start_section', document.getElementById('startSection').value);
      formData.append('end_section', document.getElementById('endSection').value);
      formData.append('description', document.getElementById('description').value);

      fetch('api/save_course.php', { method: 'POST', body: formData })
        .then(function(r) {
          if (!r.ok) throw new Error('网络错误: ' + r.status);
          return r.json();
        })
        .then(function(data) {
          alert(data.message);
          if (data.success) { closeModal(); loadCourses(currentPage); }
        })
        .catch(function(err) {
          alert('保存失败: ' + err.message);
        });
    }

    function deleteCourse(id) {
      if (!confirm('确定删除该课程吗？')) return;
      fetch('api/delete_course.php?id=' + id)
        .then(function(r) {
          if (!r.ok) throw new Error('网络错误: ' + r.status);
          return r.json();
        })
        .then(function(data) {
          alert(data.message);
          if (data.success) loadCourses(currentPage);
        })
        .catch(function(err) {
          alert('删除失败: ' + err.message);
        });
    }

    function closeModal() {
      document.getElementById('courseModal').classList.remove('show');
    }

    function escapeHtml(text) {
      var d = document.createElement('div');
      d.textContent = text || '';
      return d.innerHTML;
    }

    function showFatal(msg) {
      var tbody = document.getElementById('courseTable');
      if (tbody) tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger">⚠️ ' + escapeHtml(msg) + '<br><small>请检查 config.php 中数据库账号密码，或访问 /check.php 自检</small></td></tr>';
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