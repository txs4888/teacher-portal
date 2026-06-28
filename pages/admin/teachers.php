<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>教师管理 - 教师资料查询系统</title>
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
          <div class="nav-item active" data-page="teachers"><span class="icon">👨‍🏫</span> 教师管理</div>
          <div class="nav-item" data-page="courses"><span class="icon">📚</span> 课程管理</div>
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
          <div class="page-title-icon">👨‍🏫</div>
          <div>
            <div class="page-title">教师管理</div>
            <div class="page-subtitle">管理系统中的所有教师资料</div>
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
          <h2>教师列表</h2>
          <p>管理系统中的所有教师资料 | 共 <span id="totalTeachers">0</span> 位</p>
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
          <button class="btn btn-success" onclick="showAddModal()">➕ 新增教师</button>
        </div>

        <div class="teacher-grid" id="teacherGrid">
          <div class="text-center text-muted" style="padding:50px;">加载中...</div>
        </div>

        <div class="pagination-wrap" id="teacherPagination"></div>
      </div>
    </main>
  </div>

  <!-- 教师模态框 -->
  <div class="modal-overlay" id="teacherModal">
    <div class="modal-box" style="max-width:720px;">
      <div class="modal-header">
        <h3 id="modalTitle">新增教师</h3>
        <button class="close-btn" onclick="closeModal()">×</button>
      </div>
      <div class="modal-body">
        <form id="teacherForm">
          <input type="hidden" id="teacherId">
          
          <!-- 头像上传区 -->
          <div style="display:flex;align-items:center;gap:20px;margin-bottom:20px;padding:16px;background:var(--gray-50);border-radius:var(--radius);">
            <div style="position:relative;">
              <div id="modalPhotoPreview" style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--primary) 0%,var(--primary-light) 100%);display:flex;align-items:center;justify-content:center;font-size:28px;color:white;overflow:hidden;">
                <span id="modalPhotoInitial">👨‍🏫</span>
                <img id="modalPhotoImg" src="" style="width:100%;height:100%;object-fit:cover;display:none;">
              </div>
              <label for="modalPhotoInput" style="position:absolute;bottom:0;right:0;width:26px;height:26px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:12px;box-shadow:var(--shadow);border:2px solid white;">
                📷
              </label>
              <input type="file" id="modalPhotoInput" accept="image/jpeg,image/png,image/gif,image/webp" style="display:none;" onchange="uploadModalPhoto(this)">
            </div>
            <div>
              <div style="font-weight:600;color:var(--dark);margin-bottom:4px;">教师头像</div>
              <div style="font-size:0.78rem;color:var(--gray-500);">支持 JPG/PNG/GIF/WebP，不超过 2MB</div>
              <div id="modalUploadStatus" style="font-size:0.78rem;margin-top:4px;"></div>
            </div>
          </div>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div class="form-group">
              <label for="name">姓名 *</label>
              <input type="text" id="name" class="form-control" required placeholder="请输入姓名">
            </div>
            <div class="form-group">
              <label for="title">职称</label>
              <select id="title" class="form-control">
                <option value="">请选择</option>
                <option value="教授">教授</option>
                <option value="副教授">副教授</option>
                <option value="讲师">讲师</option>
                <option value="助教">助教</option>
              </select>
            </div>
            <div class="form-group">
              <label for="position">职务</label>
              <input type="text" id="position" class="form-control" placeholder="如：系主任">
            </div>
            <div class="form-group">
              <label for="departmentId">院系 *</label>
              <select id="departmentId" class="form-control" required>
                <option value="">请选择院系</option>
              </select>
            </div>
            <div class="form-group">
              <label for="education">学历</label>
              <select id="education" class="form-control">
                <option value="">请选择</option>
                <option value="博士">博士</option>
                <option value="硕士">硕士</option>
                <option value="本科">本科</option>
              </select>
            </div>
            <div class="form-group">
              <label for="email">邮箱</label>
              <input type="email" id="email" class="form-control" placeholder="email@university.edu">
            </div>
            <div class="form-group">
              <label for="officeLocation">办公室</label>
              <input type="text" id="officeLocation" class="form-control" placeholder="如：教学楼A栋501">
            </div>
            <div class="form-group">
              <label for="officePhone">办公电话</label>
              <input type="text" id="officePhone" class="form-control" placeholder="如：010-12345678">
            </div>
          </div>
          <div class="form-group">
            <label for="researchArea">研究方向</label>
            <input type="text" id="researchArea" class="form-control" placeholder="多个方向用逗号分隔">
          </div>
          <div class="form-group">
            <label for="introduction">个人简介</label>
            <textarea id="introduction" class="form-control" rows="3" placeholder="请输入个人简介"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeModal()">取消</button>
        <button class="btn btn-primary" onclick="saveTeacher()">保存</button>
      </div>
    </div>
  </div>

  <script>
    let currentPage = 1;
    let totalCount = 0;

    document.addEventListener('DOMContentLoaded', function() {
      loadDepartments();
      loadTeachers();
    });

    function uploadModalPhoto(input) {
      if (!input.files || !input.files[0]) return;

      var file = input.files[0];
      if (file.size > 2 * 1024 * 1024) {
        document.getElementById('modalUploadStatus').textContent = '❌ 图片不能超过 2MB';
        document.getElementById('modalUploadStatus').style.color = 'var(--danger)';
        return;
      }

      var allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
      if (!allowedTypes.includes(file.type)) {
        document.getElementById('modalUploadStatus').textContent = '❌ 只支持 JPG/PNG/GIF/WebP';
        document.getElementById('modalUploadStatus').style.color = 'var(--danger)';
        return;
      }

      var teacherId = document.getElementById('teacherId').value;
      if (!teacherId) {
        document.getElementById('modalUploadStatus').textContent = '❌ 请先保存基本信息';
        document.getElementById('modalUploadStatus').style.color = 'var(--danger)';
        return;
      }

      var formData = new FormData();
      formData.append('teacher_id', teacherId);
      formData.append('photo', file);

      document.getElementById('modalUploadStatus').textContent = '上传中...';
      document.getElementById('modalUploadStatus').style.color = 'var(--gray-500)';

      fetch('api/upload_photo.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            var photoImg = document.getElementById('modalPhotoImg');
            var photoInitial = document.getElementById('modalPhotoInitial');
            photoImg.src = '../../uploads/' + data.photo + '?t=' + new Date().getTime();
            photoImg.style.display = 'block';
            photoInitial.style.display = 'none';
            document.getElementById('modalUploadStatus').textContent = '✅ 上传成功';
            document.getElementById('modalUploadStatus').style.color = 'var(--success)';
          } else {
            document.getElementById('modalUploadStatus').textContent = '❌ ' + data.message;
            document.getElementById('modalUploadStatus').style.color = 'var(--danger)';
          }
        })
        .catch(function() {
          document.getElementById('modalUploadStatus').textContent = '❌ 上传失败';
          document.getElementById('modalUploadStatus').style.color = 'var(--danger)';
        });
    }

    function loadDepartments() {
      fetch('api/get_departments.php')
        .then(r => r.json())
        .then(data => {
          if (data && data.error) {
            showFatal('院系加载失败：' + (data.message || data.error) + (data.db_error ? '（' + data.db_error + '）' : ''));
            return;
          }
          const options = (data || []).map(d => '<option value="' + d.id + '">' + escapeHtml(d.name) + '</option>').join('');
          document.getElementById('filterDept').innerHTML += options;
          document.getElementById('departmentId').innerHTML = '<option value="">请选择院系</option>' + options;
        })
        .catch(err => showFatal('院系加载失败：' + err.message));
    }

    function loadTeachers(page) {
      currentPage = page || 1;
      var keyword = document.getElementById('searchKeyword').value;
      var dept = document.getElementById('filterDept').value;
      var title = document.getElementById('filterTitle').value;
      var params = new URLSearchParams({ page: currentPage, keyword: keyword, department_id: dept, title: title });
      fetch('api/get_teachers.php?' + params)
        .then(r => r.json())
        .then(function(data) {
          if (data && data.error) {
            showFatal('教师列表加载失败：' + (data.message || data.error) + (data.db_error ? '（' + data.db_error + '）' : ''));
            return;
          }
          if (data.total !== undefined) {
            document.getElementById('totalTeachers').textContent = data.total;
            totalCount = data.total;
          }
          renderTeachers(data.data || []);
          renderPagination();
        })
        .catch(err => showFatal('教师列表加载失败：' + err.message));
    }

    function renderTeachers(data) {
      var grid = document.getElementById('teacherGrid');
      if (!data || data.length === 0) {
        grid.innerHTML = '<div class="text-center text-muted" style="padding:50px;">暂无教师</div>';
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
            '<div class="info-row"><span class="icon">📧</span><span class="label">邮箱</span><span class="value">' + escapeHtml(t.email || '-') + '</span></div>' +
            '<div class="info-row"><span class="icon">📍</span><span class="label">办公室</span><span class="value">' + escapeHtml(t.office_location || '-') + '</span></div>' +
            '<div class="research-area">' + tags + '</div>' +
          '</div>' +
          '<div class="card-footer">' +
            '<button class="btn btn-sm btn-outline" onclick="viewTeacher(' + t.id + ')">📋 详情</button>' +
            '<a class="btn btn-sm btn-outline" href="../teacher/profile_page.php?id=' + t.id + '" target="_blank">🌐 主页</a>' +
            '<button class="btn btn-sm btn-primary" onclick="editTeacher(' + t.id + ')">✏️ 编辑</button>' +
            '<button class="btn btn-sm btn-outline" onclick="deleteTeacher(' + t.id + ')">🗑️ 删除</button>' +
          '</div>' +
        '</div>';
      }
      grid.innerHTML = html;
    }

    function renderPagination() {
      var wrap = document.getElementById('teacherPagination');
      var limit = 25;
      var totalPages = Math.ceil(totalCount / limit) || 1;
      if (totalPages <= 1) { wrap.innerHTML = ''; return; }
      var html = '<div class="pagination">';
      html += '<span class="page-info">共 ' + totalCount + ' 条，第 ' + currentPage + '/' + totalPages + ' 页</span>';
      html += '<button class="page-btn" onclick="loadTeachers(' + Math.max(1, currentPage - 1) + ')" ' + (currentPage <= 1 ? 'disabled' : '') + '>上一页</button>';
      var start = Math.max(1, currentPage - 2);
      var end = Math.min(totalPages, currentPage + 2);
      if (start > 1) { html += '<button class="page-btn" onclick="loadTeachers(1)">1</button>'; if (start > 2) html += '<span class="page-ellipsis">...</span>'; }
      for (var p = start; p <= end; p++) {
        html += '<button class="page-btn ' + (p === currentPage ? 'active' : '') + '" onclick="loadTeachers(' + p + ')">' + p + '</button>';
      }
      if (end < totalPages) { if (end < totalPages - 1) html += '<span class="page-ellipsis">...</span>'; html += '<button class="page-btn" onclick="loadTeachers(' + totalPages + ')">' + totalPages + '</button>'; }
      html += '<button class="page-btn" onclick="loadTeachers(' + Math.min(totalPages, currentPage + 1) + ')" ' + (currentPage >= totalPages ? 'disabled' : '') + '>下一页</button>';
      html += '</div>';
      wrap.innerHTML = html;
    }

    function showAddModal() {
      document.getElementById('teacherId').value = '';
      document.getElementById('teacherForm').reset();
      document.getElementById('modalPhotoImg').style.display = 'none';
      document.getElementById('modalPhotoInitial').style.display = 'flex';
      document.getElementById('modalUploadStatus').textContent = '';
      document.getElementById('modalTitle').textContent = '新增教师';
      document.getElementById('teacherModal').classList.add('show');
    }

    function editTeacher(id) {
      fetch('api/get_teacher.php?id=' + id)
        .then(r => r.json())
        .then(function(t) {
          document.getElementById('teacherId').value = t.id;
          document.getElementById('name').value = t.name || '';
          document.getElementById('title').value = t.title || '';
          document.getElementById('position').value = t.position || '';
          document.getElementById('departmentId').value = t.department_id || '';
          document.getElementById('education').value = t.education || '';
          document.getElementById('email').value = t.email || '';
          document.getElementById('officeLocation').value = t.office_location || '';
          document.getElementById('officePhone').value = t.office_phone || '';
          document.getElementById('researchArea').value = t.research_area || '';
          document.getElementById('introduction').value = t.introduction || '';

          var photoImg = document.getElementById('modalPhotoImg');
          var photoInitial = document.getElementById('modalPhotoInitial');
          if (t.photo) {
            photoImg.src = '../../uploads/' + t.photo;
            photoImg.style.display = 'block';
            photoInitial.style.display = 'none';
            photoImg.onerror = function() {
              photoImg.style.display = 'none';
              photoInitial.style.display = 'flex';
              photoInitial.textContent = '👨‍🏫';
            };
          } else {
            photoImg.style.display = 'none';
            photoInitial.style.display = 'flex';
            photoInitial.textContent = '👨‍🏫';
          }
          document.getElementById('modalUploadStatus').textContent = '';
          document.getElementById('modalTitle').textContent = '编辑教师';
          document.getElementById('teacherModal').classList.add('show');
        });
    }

    function saveTeacher() {
      var formData = new FormData();
      formData.append('id', document.getElementById('teacherId').value);
      formData.append('name', document.getElementById('name').value.trim());
      formData.append('title', document.getElementById('title').value);
      formData.append('position', document.getElementById('position').value);
      formData.append('department_id', document.getElementById('departmentId').value);
      formData.append('education', document.getElementById('education').value);
      formData.append('email', document.getElementById('email').value);
      formData.append('office_location', document.getElementById('officeLocation').value);
      formData.append('office_phone', document.getElementById('officePhone').value);
      formData.append('research_area', document.getElementById('researchArea').value);
      formData.append('introduction', document.getElementById('introduction').value);

      fetch('api/save_teacher.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(function(data) {
          alert(data.message);
          if (data.success) {
            closeModal();
            loadTeachers(currentPage);
          }
        });
    }

    function deleteTeacher(id) {
      if (!confirm('确定删除该教师吗？')) return;
      fetch('api/delete_teacher.php?id=' + id)
        .then(r => r.json())
        .then(function(data) {
          alert(data.message);
          if (data.success) loadTeachers(currentPage);
        });
    }

    function viewTeacher(id) {
      fetch('api/get_teacher.php?id=' + id)
        .then(r => r.json())
        .then(function(t) {
          alert('姓名: ' + t.name + '\n职称: ' + (t.title || '-') + '\n院系: ' + (t.department_name || '-') + '\n研究方向: ' + (t.research_area || '-') + '\n简介: ' + (t.introduction || '-'));
        });
    }

    function closeModal() {
      document.getElementById('teacherModal').classList.remove('show');
    }

    function escapeHtml(text) {
      var d = document.createElement('div');
      d.textContent = text || '';
      return d.innerHTML;
    }

    function showFatal(msg) {
      var grid = document.getElementById('teacherGrid');
      if (grid) grid.innerHTML = '<div class="text-center" style="padding:40px;color:var(--danger);"><div style="font-size:1.05rem;font-weight:600;margin-bottom:8px;">⚠️ ' + escapeHtml(msg) + '</div><div style="font-size:0.85rem;color:var(--gray-500);">请检查 config.php 中数据库账号密码，或访问 /check.php 自检</div></div>';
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