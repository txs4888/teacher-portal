<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>我的课程 - 教师资料查询系统</title>
  <link rel="stylesheet" href="../../css/style.css">
  <style>
    .course-card-item {
      border: 1px solid var(--gray-200);
      border-radius: var(--radius);
      margin-bottom: 16px;
      overflow: hidden;
      transition: all 0.2s;
    }
    .course-card-item:hover { border-color: var(--primary); }
    .course-card-header {
      background: var(--gray-50);
      padding: 16px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      cursor: pointer;
    }
    .course-card-header:hover { background: var(--gray-100); }
    .course-card-header h4 {
      font-size: 1.05rem;
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 4px;
    }
    .course-card-header .course-meta {
      font-size: 0.8rem;
      color: var(--gray-500);
    }
    .course-card-toggle { font-size: 1.2rem; color: var(--gray-400); transition: transform 0.2s; }
    .course-card-toggle.open { transform: rotate(180deg); }
    .course-card-body {
      padding: 20px;
      border-top: 1px solid var(--gray-200);
      display: none;
    }
    .course-card-body.open { display: block; }

    .materials-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 15px;
    }
    .materials-toolbar h5 { font-size: 0.9rem; color: var(--gray-600); margin: 0; }
    .material-list { display: flex; flex-direction: column; gap: 10px; }
    .material-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 16px;
      background: var(--gray-50);
      border-radius: var(--radius);
      border: 1px solid var(--gray-200);
    }
    .material-item:hover { border-color: var(--primary); }
    .material-icon {
      width: 40px;
      height: 40px;
      background: var(--primary);
      border-radius: var(--radius);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      color: white;
      flex-shrink: 0;
    }
    .material-info { flex: 1; min-width: 0; }
    .material-info .material-title {
      font-size: 0.9rem;
      font-weight: 500;
      color: var(--dark);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .material-info .material-meta {
      font-size: 0.75rem;
      color: var(--gray-500);
      margin-top: 2px;
    }
    .material-actions { display: flex; gap: 8px; }
    .material-actions button {
      padding: 5px 12px;
      font-size: 0.8rem;
      border-radius: var(--radius);
      border: none;
      cursor: pointer;
      transition: all 0.2s;
    }
    .material-actions .btn-download {
      background: var(--primary);
      color: white;
    }
    .material-actions .btn-delete {
      background: var(--gray-200);
      color: var(--gray-700);
    }
    .material-actions .btn-delete:hover { background: var(--danger); color: white; }

    .upload-area {
      border: 2px dashed var(--gray-300);
      border-radius: var(--radius);
      padding: 24px;
      text-align: center;
      margin-top: 15px;
      transition: all 0.2s;
    }
    .upload-area:hover { border-color: var(--primary); background: rgba(26,115,232,0.02); }
    .upload-area input[type="file"] { display: none; }
    .upload-btn {
      display: inline-block;
      padding: 8px 20px;
      background: var(--primary);
      color: white;
      border-radius: var(--radius);
      cursor: pointer;
      font-size: 0.9rem;
    }
    .upload-form { display: none; margin-top: 15px; }
    .upload-form.show { display: block; }
    .upload-form input, .upload-form textarea {
      width: 100%;
      padding: 10px 14px;
      border: 1.5px solid var(--gray-200);
      border-radius: var(--radius);
      font-size: 0.9rem;
      margin-bottom: 10px;
      box-sizing: border-box;
    }
    .upload-form input:focus, .upload-form textarea:focus {
      border-color: var(--primary);
      outline: none;
    }
    .upload-form-actions { display: flex; gap: 10px; }
    .upload-form-actions button {
      padding: 8px 20px;
      border-radius: var(--radius);
      border: none;
      cursor: pointer;
      font-size: 0.9rem;
    }
    .upload-form-actions .btn-confirm { background: var(--primary); color: white; }
    .upload-form-actions .btn-cancel { background: var(--gray-200); color: var(--gray-700); }

    .empty-materials { text-align: center; padding: 30px; color: var(--gray-500); font-size: 0.9rem; }
    .file-type-badge {
      padding: 2px 8px;
      border-radius: 4px;
      font-size: 0.7rem;
      font-weight: 600;
      text-transform: uppercase;
    }
    .file-type-badge.pdf { background: #fecaca; color: #dc2626; }
    .file-type-badge.pptx, .file-type-badge.ppt { background: #fef3c7; color: #d97706; }
    .file-type-badge.doc, .file-type-badge.docx { background: #dbeafe; color: #2563eb; }
    .file-type-badge.zip, .file-type-badge.rar { background: #d1fae5; color: #059669; }
    .file-type-badge.pdf { background: #fecaca; color: #dc2626; }
    .file-type-badge.default { background: var(--gray-100); color: var(--gray-600); }

    .toast {
      position: fixed;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%) translateY(100px);
      background: var(--dark);
      color: var(--white);
      padding: 12px 24px;
      border-radius: var(--radius);
      font-size: 0.9rem;
      opacity: 0;
      transition: all 0.3s;
      z-index: 9999;
    }
    .toast.show { transform: translateX(-50%) translateY(0); opacity: 1; }
  </style>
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
         <span>👤 <?php echo htmlspecialchars($_SESSION['real_name']); ?></span><br>
         <small>👨‍🏫 教师</small>
        </div>
      </div>
      <nav class="sidebar-nav">
        <div class="nav-section">
          <div class="nav-section-title">我的主页</div>
          <div class="nav-item" data-page="dashboard"><span class="icon">📊</span> 控制台</div>
          <div class="nav-item" data-page="profile"><span class="icon">👤</span> 我的资料</div>
          <div class="nav-item active" data-page="my-courses"><span class="icon">📚</span> 我的课程</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">学生</div>
          <div class="nav-item" data-page="students"><span class="icon">👥</span> 关注我的学生</div>
          <div class="nav-item" data-page="reviews"><span class="icon">💬</span> 学生评价</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">其他</div>
          <div class="nav-item" onclick="window.open('../common/campus_map.php','_blank')"><span class="icon">🗺️</span> 校园地图</div>
          <div class="nav-item" onclick="location.href='../common/logout.php'"><span class="icon">🚪</span> 退出系统</div>
        </div>
      </nav>
    </aside>

    <main class="main-content">
      <header class="topbar">
        <button class="toggle-sidebar" onclick="toggleSidebar()">☰</button>
        <h1 class="page-title">我的课程</h1>
        <div class="topbar-actions">
          <div class="user-dropdown">
            <div class="avatar"><?php echo mb_substr($_SESSION['real_name'], 0, 1); ?></div>
            <span><?php echo htmlspecialchars($_SESSION['real_name']); ?></span>
          </div>
        </div>
      </header>

      <div class="content-area">
        <div class="card">
          <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;">
            <h3>📚 我的授课列表</h3>
            <span style="font-size:0.85rem;color:var(--gray-500);">点击课程查看/上传资料</span>
          </div>
          <div class="card-body" id="coursesList" style="padding:20px;">
            <div class="text-center text-muted">加载中...</div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- 上传表单（隐藏） -->
  <div id="uploadFormContainer" style="display:none;">
    <div style="padding:15px 0;">
      <input type="text" id="materialTitle" placeholder="资料标题（必填）" style="width:100%;padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:6px;font-size:0.9rem;margin-bottom:10px;box-sizing:border-box;">
      <textarea id="materialDesc" placeholder="资料说明（选填）" style="width:100%;padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:6px;font-size:0.9rem;margin-bottom:10px;resize:vertical;min-height:60px;box-sizing:border-box;"></textarea>
      <div id="selectedFileName" style="font-size:0.85rem;color:#666;margin-bottom:10px;"></div>
      <div style="display:flex;gap:10px;">
        <button class="btn btn-primary btn-sm" onclick="confirmUpload()" style="padding:8px 20px;border:none;border-radius:6px;background:#2563eb;color:white;cursor:pointer;font-size:0.9rem;">确认上传</button>
        <button class="btn btn-secondary btn-sm" onclick="cancelUpload()" style="padding:8px 20px;border:none;border-radius:6px;background:#e2e8f0;color:#666;cursor:pointer;font-size:0.9rem;">取消</button>
      </div>
    </div>
  </div>

  <script>
    var coursesData = [];
    var currentCourseId = null;
    var selectedFile = null;

    document.addEventListener('DOMContentLoaded', function() {
      fetch('api/get_my_courses.php')
        .then(function(r) { return r.json(); })
        .then(function(data) {
          coursesData = data;
          const container = document.getElementById('coursesList');
          if (data.length === 0) {
            container.innerHTML = '<div class="text-center text-muted">暂无课程</div>';
            return;
          }
          var html = '';
          for (var i = 0; i < data.length; i++) {
            var c = data[i];
            html += '<div class="course-card-item" id=\"course_' + c.id + '\">' +
              '<div class="course-card-header" onclick=\"toggleCourse(' + c.id + ')\">' +
                '<div>' +
                  '<h4>' + escapeHtml(c.name) + '</h4>' +
                  '<div class="course-meta\">' + escapeHtml(c.code || '') + ' · 周' + (c.weekday || '-') + ' 第' + (c.start_section || '-') + '-' + (c.end_section || '-') + '节 · ' + escapeHtml(c.location || '待定') + '</div>' +
                '</div>' +
                '<div style=\"display:flex;align-items:center;gap:12px;\">' +
                  '<span style=\"font-size:0.8rem;color:var(--gray-500);\">👥 ' + (c.current_count || 0) + '/' + (c.capacity || '-') + '</span>' +
                  '<span class=\"course-card-toggle\">▼</span>' +
                '</div>' +
              '</div>' +
              '<div class="course-card-body" id=\"course_body_' + c.id + '\">' +
                '<div class=\"materials-toolbar\">' +
                  '<h5>📂 课程资料</h5>' +
                  '<button class=\"btn btn-primary btn-sm\" onclick=\"showUploadForm(' + c.id + ')\" style=\"padding:6px 14px;border:none;border-radius:6px;background:#2563eb;color:white;cursor:pointer;font-size:0.8rem;\">➕ 上传资料</button>' +
                '</div>' +
                '<div id=\"materials_list_' + c.id + '\"><div class=\"empty-materials\">加载中...</div></div>' +
              '</div>' +
            '</div>';
          }
          container.innerHTML = html;
          // 自动加载第一个课程的资料
          if (data.length > 0) {
            loadMaterials(data[0].id);
          }
        });
    });

    function toggleCourse(courseId) {
      var body = document.getElementById('course_body_' + courseId);
      var toggle = body.previousElementSibling.querySelector('.course-card-toggle');
      if (body.classList.contains('open')) {
        body.classList.remove('open');
        toggle.classList.remove('open');
      } else {
        body.classList.add('open');
        toggle.classList.add('open');
        currentCourseId = courseId;
        loadMaterials(courseId);
      }
    }

    function loadMaterials(courseId) {
      var list = document.getElementById('materials_list_' + courseId);
      list.innerHTML = '<div class="empty-materials">加载中...</div>';
      fetch('api/get_materials.php?course_id=' + courseId)
        .then(function(r) { return r.json(); })
        .then(function(data) {
          if (data.length === 0) {
            list.innerHTML = '<div class="empty-materials">暂无资料，点击右上角上传</div>';
            return;
          }
          var html = '<div class="material-list">';
          for (var i = 0; i < data.length; i++) {
            var m = data[i];
            var ext = (m.file_type || '').toLowerCase();
            var typeClass = 'default';
            if (['pdf'].indexOf(ext) !== -1) typeClass = 'pdf';
            else if (['pptx', 'ppt'].indexOf(ext) !== -1) typeClass = 'pptx';
            else if (['doc', 'docx'].indexOf(ext) !== -1) typeClass = 'doc';
            else if (['zip', 'rar'].indexOf(ext) !== -1) typeClass = 'zip';
            var sizeStr = formatFileSize(m.file_size);
            var dlCount = m.download_count || 0;
            html += '<div class="material-item">' +
              '<div class="material-icon">📄</div>' +
              '<div class="material-info">' +
                '<div class="material-title">' + escapeHtml(m.title) + '</div>' +
                '<div class="material-meta"><span class="file-type-badge ' + typeClass + '">' + escapeHtml(ext) + '</span> ' + sizeStr + ' · 下载 ' + dlCount + ' 次</div>' +
                (m.description ? '<div style="font-size:0.75rem;color:var(--gray-500);margin-top:3px;">' + escapeHtml(m.description) + '</div>' : '') +
              '</div>' +
              '<div class="material-actions">' +
                '<button class="btn-download" onclick="downloadMaterial(' + m.id + ')">⬇️ 下载</button>' +
                '<button class="btn-delete" onclick="deleteMaterial(' + m.id + ', ' + courseId + ')">🗑️ 删除</button>' +
              '</div>' +
            '</div>';
          }
          html += '</div>';
          list.innerHTML = html;
        })
        .catch(function() {
          list.innerHTML = '<div class="empty-materials">加载失败</div>';
        });
    }

    function showUploadForm(courseId) {
      currentCourseId = courseId;
      var form = document.getElementById('uploadFormContainer');
      var courseBody = document.getElementById('course_body_' + courseId);
      var existing = courseBody.querySelector('.upload-area');
      if (existing) existing.remove();

      var uploadArea = document.createElement('div');
      uploadArea.className = 'upload-area';
      uploadArea.innerHTML = '<input type="file" id="fileInput" onchange="onFileSelected(this)">' +
        '<div style="margin-bottom:10px;color:var(--gray-500);font-size:0.9rem;">点击选择文件 或拖拽文件到此处</div>' +
        '<label class="upload-btn" for="fileInput">📁 选择文件</label>' +
        '<div id="uploadFormInner" style="display:none;margin-top:15px;">' +
          '<input type="text" id="materialTitle" placeholder="资料标题（必填）" style="width:100%;padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:6px;font-size:0.9rem;margin-bottom:10px;box-sizing:border-box;">' +
          '<textarea id="materialDesc" placeholder="资料说明（选填）" style="width:100%;padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:6px;font-size:0.9rem;margin-bottom:10px;resize:vertical;min-height:60px;box-sizing:border-box;"></textarea>' +
          '<div id="selectedFileName" style="font-size:0.85rem;color:#666;margin-bottom:10px;"></div>' +
          '<div style="display:flex;gap:10px;">' +
            '<button onclick="confirmUpload()" style="padding:8px 20px;border:none;border-radius:6px;background:#2563eb;color:white;cursor:pointer;font-size:0.9rem;">确认上传</button>' +
            '<button onclick="cancelUpload()" style="padding:8px 20px;border:none;border-radius:6px;background:#e2e8f0;color:#666;cursor:pointer;font-size:0.9rem;">取消</button>' +
          '</div>' +
        '</div>';
      courseBody.appendChild(uploadArea);

      // 文件选择事件
      var fileInput = uploadArea.querySelector('#fileInput');
      fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
          selectedFile = this.files[0];
          document.getElementById('selectedFileName').textContent = '已选: ' + selectedFile.name;
          document.getElementById('uploadFormInner').style.display = 'block';
        }
      });
    }

    function onFileSelected(input) {
      if (input.files.length > 0) {
        selectedFile = input.files[0];
        document.getElementById('selectedFileName').textContent = '已选: ' + selectedFile.name;
        document.getElementById('uploadFormInner').style.display = 'block';
      }
    }

    function confirmUpload() {
      if (!selectedFile) { showToast('请先选择文件'); return; }
      var title = document.getElementById('materialTitle').value.trim();
      if (!title) { showToast('请填写资料标题'); return; }
      var description = document.getElementById('materialDesc').value.trim();

      var formData = new FormData();
      formData.append('course_id', currentCourseId);
      formData.append('title', title);
      formData.append('description', description);
      formData.append('file', selectedFile);

      fetch('api/upload_material.php', { method: 'POST', body: formData })
        .then(function(r) { return r.json(); })
        .then(function(data) {
          showToast(data.message);
          if (data.success) {
            selectedFile = null;
            loadMaterials(currentCourseId);
          }
        })
        .catch(function() { showToast('上传失败'); });
    }

    function cancelUpload() {
      selectedFile = null;
      var courseBody = document.getElementById('course_body_' + currentCourseId);
      var uploadArea = courseBody.querySelector('.upload-area');
      if (uploadArea) uploadArea.remove();
    }

    function downloadMaterial(id) {
      window.open('api/download_material.php?id=' + id, '_blank');
    }

    function deleteMaterial(id, courseId) {
      if (!confirm('确定删除该资料吗？')) return;
      fetch('api/delete_material.php?id=' + id)
        .then(function(r) { return r.json(); })
        .then(function(data) {
          showToast(data.message);
          if (data.success) loadMaterials(courseId);
        })
        .catch(function() { showToast('删除失败'); });
    }

    function formatFileSize(bytes) {
      if (!bytes) return '0 B';
      if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
      if (bytes >= 1024) return (bytes / 1024).toFixed(1) + ' KB';
      return bytes + ' B';
    }

    function showToast(msg) {
      var existing = document.querySelector('.toast');
      if (existing) existing.remove();
      var toast = document.createElement('div');
      toast.className = 'toast';
      toast.textContent = msg;
      document.body.appendChild(toast);
      setTimeout(function() { toast.classList.add('show'); }, 10);
      setTimeout(function() {
        toast.classList.remove('show');
        setTimeout(function() { toast.remove(); }, 300);
      }, 2000);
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