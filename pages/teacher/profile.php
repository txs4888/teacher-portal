<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>我的资料 - 教师资料查询系统</title>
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
          <div class="nav-item active" data-page="profile"><span class="icon">👤</span> 我的资料</div>
          <div class="nav-item" data-page="my-courses"><span class="icon">📚</span> 我的课程</div>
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
        <h1 class="page-title">我的资料</h1>
        <div class="topbar-actions">
          <div class="user-dropdown">
            <div class="avatar"><?php echo mb_substr($_SESSION['real_name'], 0, 1); ?></div>
            <span><?php echo htmlspecialchars($_SESSION['real_name']); ?></span>
          </div>
        </div>
      </header>

      <div class="content-area">
        <div class="card">
          <div class="card-header">
            <h3>个人资料</h3>
          </div>
          <div class="card-body">
            <form id="profileForm">
              <input type="hidden" id="teacherId">
              
              <!-- 头像上传区 -->
              <div style="display:flex;align-items:center;gap:20px;margin-bottom:24px;padding:20px;background:var(--gray-50);border-radius:var(--radius);">
                <div style="position:relative;">
                  <div id="photoPreview" style="width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,var(--primary) 0%,var(--primary-light) 100%);display:flex;align-items:center;justify-content:center;font-size:36px;color:white;overflow:hidden;">
                    <span id="photoInitial"><?php echo mb_substr($_SESSION['real_name'], 0, 1); ?></span>
                    <img id="photoImg" src="" style="width:100%;height:100%;object-fit:cover;display:none;">
                  </div>
                  <label for="photoInput" style="position:absolute;bottom:0;right:0;width:28px;height:28px;border-radius:50%;background:var(--primary);color:white;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:14px;box-shadow:var(--shadow);border:2px solid white;">
                    📷
                  </label>
                  <input type="file" id="photoInput" accept="image/jpeg,image/png,image/gif,image/webp" style="display:none;" onchange="uploadPhoto(this)">
                </div>
                <div>
                  <div style="font-weight:600;color:var(--dark);margin-bottom:4px;">上传头像</div>
                  <div style="font-size:0.8rem;color:var(--gray-500);">支持 JPG/PNG/GIF/WebP，不超过 2MB</div>
                  <div id="uploadStatus" style="font-size:0.8rem;margin-top:4px;"></div>
                </div>
              </div>

              <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div class="form-group">
                  <label for="name">姓名</label>
                  <input type="text" id="name" class="form-control" readonly>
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
                <textarea id="introduction" class="form-control" rows="4" placeholder="请输入个人简介"></textarea>
              </div>
              <button type="button" class="btn btn-primary" onclick="saveProfile()">💾 保存修改</button>
            </form>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', loadMyProfile);

    function loadMyProfile() {
      fetch('api/get_my_profile.php')
        .then(r => r.json())
        .then(data => {
          if (data.error) {
            alert('加载失败');
            return;
          }
          document.getElementById('teacherId').value = data.id || '';
          document.getElementById('name').value = data.name || '';
          document.getElementById('title').value = data.title || '';
          document.getElementById('position').value = data.position || '';
          document.getElementById('education').value = data.education || '';
          document.getElementById('email').value = data.email || '';
          document.getElementById('officeLocation').value = data.office_location || '';
          document.getElementById('officePhone').value = data.office_phone || '';
          document.getElementById('researchArea').value = data.research_area || '';
          document.getElementById('introduction').value = data.introduction || '';

          // Load photo
          if (data.photo) {
            var photoImg = document.getElementById('photoImg');
            var photoInitial = document.getElementById('photoInitial');
            photoImg.src = '../../uploads/' + data.photo;
            photoImg.style.display = 'block';
            photoInitial.style.display = 'none';
            photoImg.onerror = function() {
              photoImg.style.display = 'none';
              photoInitial.style.display = 'flex';
            };
          }
        });
    }

    function uploadPhoto(input) {
      if (!input.files || !input.files[0]) return;

      var file = input.files[0];
      var maxSize = 2 * 1024 * 1024;
      if (file.size > maxSize) {
        alert('图片不能超过 2MB');
        return;
      }

      var allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
      if (!allowedTypes.includes(file.type)) {
        alert('只支持 JPG/PNG/GIF/WebP 格式');
        return;
      }

      var teacherId = document.getElementById('teacherId').value;
      if (!teacherId) {
        alert('请先保存基本信息后再上传头像');
        return;
      }

      var formData = new FormData();
      formData.append('teacher_id', teacherId);
      formData.append('photo', file);

      document.getElementById('uploadStatus').textContent = '上传中...';
      document.getElementById('uploadStatus').style.color = 'var(--gray-500)';

      fetch('api/upload_photo.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            var photoImg = document.getElementById('photoImg');
            var photoInitial = document.getElementById('photoInitial');
            photoImg.src = '../../uploads/' + data.photo + '?t=' + new Date().getTime();
            photoImg.style.display = 'block';
            photoInitial.style.display = 'none';
            document.getElementById('uploadStatus').textContent = '✅ 上传成功';
            document.getElementById('uploadStatus').style.color = 'var(--success)';
          } else {
            document.getElementById('uploadStatus').textContent = '❌ ' + data.message;
            document.getElementById('uploadStatus').style.color = 'var(--danger)';
          }
        })
        .catch(function() {
          document.getElementById('uploadStatus').textContent = '❌ 上传失败';
          document.getElementById('uploadStatus').style.color = 'var(--danger)';
        });
    }

    function saveProfile() {
      const formData = new FormData();
      formData.append('id', document.getElementById('teacherId').value);
      formData.append('title', document.getElementById('title').value);
      formData.append('position', document.getElementById('position').value);
      formData.append('education', document.getElementById('education').value);
      formData.append('email', document.getElementById('email').value);
      formData.append('office_location', document.getElementById('officeLocation').value);
      formData.append('office_phone', document.getElementById('officePhone').value);
      formData.append('research_area', document.getElementById('researchArea').value);
      formData.append('introduction', document.getElementById('introduction').value);

      fetch('api/save_profile.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
          alert(data.message);
        });
    }

    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('open');
    }

    document.querySelectorAll('.nav-item[data-page]').forEach(item => {
      item.addEventListener('click', function() {
        const page = this.dataset.page;
        if (page) location.href = page + '.php';
      });
    });
  </script>
  <script src="../../js/app.js"></script>
</body>
</html>