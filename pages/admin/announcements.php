<?php
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>公告管理 - 教师资料查询系统</title>
  <link rel="stylesheet" href="../../css/style.css">
  <style>
    .cat-tag {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 3px 10px;
      border-radius: var(--radius-full);
      font-size: 0.72rem;
      font-weight: 600;
    }
    .cat-tag.通知 { background: var(--primary-50, var(--bg-muted)); color: var(--primary); }
    .cat-tag.讲座 { background: var(--info-light); color: #0e7490; }
    .cat-tag.比赛 { background: var(--warning-light); color: #b45309; }
    .cat-tag.活动 { background: var(--success-light); color: #047857; }

    .pin-icon { color: var(--danger); font-size: 14px; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }
    @media (max-width: 768px) { .form-row, .form-row-3 { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <div class="dashboard-wrapper">
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <div class="logo-area">
          <div class="logo-icon">
            <img src="../../images/logo.png" alt="logo" onerror="this.outerHTML='<div class=\'logo-placeholder\'>🎓</div>'">
          </div>
          <div class="logo-text">
            <h2>吉林师范大学</h2>
            <p>教师资料查询系统 · 管理端</p>
          </div>
        </div>
        <div class="user-info">
          <div class="user-avatar"><?php echo mb_substr($_SESSION['real_name'], 0, 1); ?></div>
          <div class="user-details">
            <div class="name"><?php echo htmlspecialchars($_SESSION['real_name']); ?></div>
            <div class="role">🛡️ 系统管理员</div>
          </div>
        </div>
      </div>
      <nav class="sidebar-nav">
        <div class="nav-section">
          <div class="nav-section-title">数据中心</div>
          <div class="nav-item" data-page="dashboard"><span class="icon">📊</span> 控制台</div>
          <div class="nav-item" data-page="teachers"><span class="icon">👨‍🏫</span> 教师管理</div>
          <div class="nav-item" data-page="courses"><span class="icon">📚</span> 课程管理</div>
          <div class="nav-item" data-page="departments"><span class="icon">🏛️</span> 院系管理</div>
          <div class="nav-item" data-page="users"><span class="icon">👥</span> 用户管理</div>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">运营</div>
          <div class="nav-item active" data-page="announcements"><span class="icon">📢</span> 公告管理</div>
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
        <button class="toggle-sidebar" aria-label="菜单">☰</button>
        <div class="page-title-wrap">
          <div class="page-title-icon">📢</div>
          <div>
            <div class="page-title">公告管理</div>
            <div class="page-subtitle">发布通知、讲座、比赛、活动</div>
          </div>
        </div>
        <div class="topbar-actions">
          <button class="btn btn-primary btn-sm" onclick="openEditor()">➕ 发布公告</button>
        </div>
      </header>

      <div class="content-area">
        <div class="search-bar">
          <div class="search-input-wrap">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchInput" placeholder="搜索标题/内容..." onkeyup="if(event.keyCode===13)loadList()">
          </div>
          <select id="filterCategory" onchange="loadList()">
            <option value="">全部分类</option>
            <option value="通知">📌 通知</option>
            <option value="讲座">🎤 讲座</option>
            <option value="比赛">🏆 比赛</option>
            <option value="活动">🎉 活动</option>
          </select>
          <select id="filterStatus" onchange="loadList()">
            <option value="">全部状态</option>
            <option value="1">已启用</option>
            <option value="0">已禁用</option>
          </select>
          <button class="btn btn-outline btn-sm" onclick="loadList()">刷新</button>
        </div>

        <div class="card">
          <div class="card-body" style="padding:0;">
            <div class="table-responsive">
              <table class="data-table">
                <thead>
                  <tr>
                    <th style="width:50px;">置顶</th>
                    <th>标题</th>
                    <th style="width:90px;">分类</th>
                    <th style="width:140px;">活动/截止时间</th>
                    <th style="width:120px;">浏览</th>
                    <th style="width:90px;">状态</th>
                    <th style="width:200px;">操作</th>
                  </tr>
                </thead>
                <tbody id="listBody">
                  <tr><td colspan="7" class="text-center text-muted" style="padding:40px;">加载中...</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- 编辑器 -->
  <div class="modal-overlay" id="editorModal">
    <div class="modal-box" style="max-width:720px;">
      <div class="modal-header">
        <h3 id="editorTitle">📢 发布公告</h3>
        <button class="close-btn" onclick="closeEditor()">×</button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="editId">
        <div class="form-group">
          <label>公告标题 *</label>
          <input type="text" id="editTitle" class="form-control" placeholder="简明扼要的标题">
        </div>
        <div class="form-group">
          <label>简介（可选）</label>
          <input type="text" id="editSummary" class="form-control" placeholder="一句话简介">
        </div>
        <div class="form-row-3">
          <div class="form-group">
            <label>分类</label>
            <select id="editCategory" class="form-control">
              <option value="通知">📌 通知</option>
              <option value="讲座">🎤 讲座</option>
              <option value="比赛">🏆 比赛</option>
              <option value="活动">🎉 活动</option>
            </select>
          </div>
          <div class="form-group">
            <label>主办方</label>
            <input type="text" id="editOrganizer" class="form-control" placeholder="如：教务处">
          </div>
          <div class="form-group">
            <label>状态</label>
            <select id="editStatus" class="form-control">
              <option value="1">启用</option>
              <option value="0">禁用</option>
            </select>
          </div>
        </div>
        <div class="form-row-3">
          <div class="form-group">
            <label>活动/事件时间</label>
            <input type="datetime-local" id="editEventDate" class="form-control">
          </div>
          <div class="form-group">
            <label>报名截止</label>
            <input type="datetime-local" id="editDeadline" class="form-control">
          </div>
          <div class="form-group">
            <label>活动地点</label>
            <input type="text" id="editLocation" class="form-control" placeholder="如：图书馆报告厅">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>是否允许报名</label>
            <select id="editAllowReg" class="form-control">
              <option value="0">否（仅展示）</option>
              <option value="1">是（可报名）</option>
            </select>
          </div>
          <div class="form-group">
            <label>最大队伍人数</label>
            <input type="number" id="editMaxTeam" class="form-control" value="5" min="1" max="50">
          </div>
        </div>
        <div class="form-group">
          <label>置顶</label>
          <select id="editPinned" class="form-control">
            <option value="0">普通</option>
            <option value="1">📌 置顶</option>
          </select>
        </div>
        <div class="form-group">
          <label>公告内容 * <small style="color:var(--text-tertiary);">支持 HTML 标签</small></label>
          <textarea id="editContent" class="form-control" rows="8" placeholder="公告的详细内容..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline" onclick="closeEditor()">取消</button>
        <button class="btn btn-primary" onclick="saveAnnouncement()">💾 保存</button>
      </div>
    </div>
  </div>

  <script src="../../js/app.js"></script>
  <script>
    async function loadList() {
      const data = await fetchJson('../../api/get_announcements.php');
      if (!data) return;
      let list = data.data || [];
      const kw = document.getElementById('searchInput').value;
      const cat = document.getElementById('filterCategory').value;
      const status = document.getElementById('filterStatus').value;
      if (cat) list = list.filter(x => x.category === cat);
      if (status !== '') list = list.filter(x => String(x.status) === status);
      if (kw) list = list.filter(x => (x.title + (x.summary || '') + x.content).includes(kw));
      renderList(list);
    }

    function renderList(list) {
      const tbody = document.getElementById('listBody');
      if (!list.length) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted" style="padding:40px;">暂无公告</td></tr>';
        return;
      }
      const catMap = { 通知: '通知', 讲座: '讲座', 比赛: '比赛', 活动: '活动' };
      tbody.innerHTML = list.map(x => {
        const cat = x.category || '通知';
        const dt = (x.event_date || x.registration_deadline || '').substring(0, 16).replace('T', ' ');
        return '<tr>' +
          '<td style="text-align:center;">' + (x.pinned == 1 ? '<span class="pin-icon" title="已置顶">📌</span>' : '-') + '</td>' +
          '<td><div style="font-weight:600;max-width:380px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + escapeHtml(x.title) + '</div>' + (x.summary ? '<div style="font-size:0.75rem;color:var(--text-tertiary);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + escapeHtml(x.summary) + '</div>' : '') + '</td>' +
          '<td><span class="cat-tag ' + cat + '">' + escapeHtml(cat) + '</span></td>' +
          '<td style="font-size:0.8rem;color:var(--text-tertiary);">' + (dt || '-') + '</td>' +
          '<td>👁 ' + (x.view_count || 0) + '</td>' +
          '<td><span class="status-badge ' + (x.status == 1 ? 'active' : 'disabled') + '">' + (x.status == 1 ? '已启用' : '已禁用') + '</span></td>' +
          '<td>' +
            '<button class="btn btn-sm btn-ghost" onclick="editOne(' + x.id + ')">编辑</button>' +
            '<button class="btn btn-sm btn-ghost" onclick="pinOne(' + x.id + ')">' + (x.pinned == 1 ? '取消置顶' : '置顶') + '</button>' +
            '<button class="btn btn-sm btn-ghost" onclick="toggleStatus(' + x.id + ')">' + (x.status == 1 ? '禁用' : '启用') + '</button>' +
            '<button class="btn btn-sm btn-ghost" style="color:var(--danger);" onclick="deleteOne(' + x.id + ')">删除</button>' +
          '</td>' +
        '</tr>';
      }).join('');
    }

    function openEditor() {
      document.getElementById('editorTitle').textContent = '📢 发布公告';
      ['editId','editTitle','editSummary','editOrganizer','editLocation','editContent'].forEach(id => document.getElementById(id).value = '');
      document.getElementById('editCategory').value = '通知';
      document.getElementById('editStatus').value = '1';
      document.getElementById('editAllowReg').value = '0';
      document.getElementById('editMaxTeam').value = '5';
      document.getElementById('editPinned').value = '0';
      document.getElementById('editEventDate').value = '';
      document.getElementById('editDeadline').value = '';
      openModal('editorModal');
    }

    function closeEditor() { closeModal('editorModal'); }

    async function editOne(id) {
      const data = await fetchJson('../../api/get_announcements.php?id=' + id);
      if (!data || !data.data) return;
      const x = data.data;
      document.getElementById('editorTitle').textContent = '✏️ 编辑公告';
      document.getElementById('editId').value = x.id;
      document.getElementById('editTitle').value = x.title || '';
      document.getElementById('editSummary').value = x.summary || '';
      document.getElementById('editContent').value = x.content || '';
      document.getElementById('editCategory').value = x.category || '通知';
      document.getElementById('editOrganizer').value = x.organizer || '';
      document.getElementById('editLocation').value = x.location || '';
      document.getElementById('editStatus').value = x.status;
      document.getElementById('editAllowReg').value = x.allow_registration || 0;
      document.getElementById('editMaxTeam').value = x.max_team_size || 5;
      document.getElementById('editPinned').value = x.pinned || 0;
      document.getElementById('editEventDate').value = x.event_date ? x.event_date.replace(' ', 'T').substring(0, 16) : '';
      document.getElementById('editDeadline').value = x.registration_deadline ? x.registration_deadline.replace(' ', 'T').substring(0, 16) : '';
      openModal('editorModal');
    }

    function fmtDT(s) { return s ? s.replace('T', ' ') + ':00' : null; }

    async function saveAnnouncement() {
      const payload = {
        id: document.getElementById('editId').value,
        title: document.getElementById('editTitle').value.trim(),
        summary: document.getElementById('editSummary').value.trim(),
        content: document.getElementById('editContent').value.trim(),
        category: document.getElementById('editCategory').value,
        organizer: document.getElementById('editOrganizer').value.trim(),
        location: document.getElementById('editLocation').value.trim(),
        event_date: fmtDT(document.getElementById('editEventDate').value),
        registration_deadline: fmtDT(document.getElementById('editDeadline').value),
        allow_registration: document.getElementById('editAllowReg').value,
        max_team_size: document.getElementById('editMaxTeam').value,
        pinned: document.getElementById('editPinned').value,
        status: document.getElementById('editStatus').value
      };
      if (!payload.title || !payload.content) {
        toast.warning('标题和内容不能为空');
        return;
      }
      const res = await api('../../api/get_announcements.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      if (res.success) {
        toast.success(res.message);
        closeEditor();
        loadList();
      } else {
        toast.error(res.message || '保存失败');
      }
    }

    async function toggleStatus(id) {
      const res = await api('../../api/get_announcements.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'toggle', id })
      });
      if (res.success) { toast.success(res.message); loadList(); }
      else toast.error(res.message);
    }

    async function pinOne(id) {
      const res = await api('../../api/get_announcements.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'pin', id })
      });
      if (res.success) { toast.success(res.message); loadList(); }
      else toast.error(res.message);
    }

    async function deleteOne(id) {
      if (!confirm('确定要删除这条公告吗？此操作不可撤销！')) return;
      const res = await api('../../api/get_announcements.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'delete', id })
      });
      if (res.success) { toast.success(res.message); loadList(); }
      else toast.error(res.message);
    }

    document.addEventListener('DOMContentLoaded', loadList);
  </script>
</body>
</html>
