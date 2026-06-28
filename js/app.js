/* ============================================================
   教师资料查询系统 - 全局交互工具
   主题切换 / Toast / 通知 / 全局搜索 / 工具函数
   ============================================================ */

(function() {
  'use strict';

  // ============================================================
  // 1. 主题管理
  // ============================================================
  const THEME_KEY = 'tp_theme';

  function getTheme() {
    return localStorage.getItem(THEME_KEY) || 'light';
  }

  function setTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem(THEME_KEY, theme);
    updateThemeIcon(theme);
  }

  function updateThemeIcon(theme) {
    document.querySelectorAll('.theme-toggle').forEach(btn => {
      const sun = btn.querySelector('.sun');
      const moon = btn.querySelector('.moon');
      if (sun && moon) {
        sun.style.opacity = theme === 'dark' ? '0' : '1';
        moon.style.opacity = theme === 'dark' ? '1' : '0';
      }
    });
  }

  function toggleTheme() {
    setTheme(getTheme() === 'dark' ? 'light' : 'dark');
  }

  // 初始化主题
  setTheme(getTheme());

  // ============================================================
  // 2. Toast 通知
  // ============================================================
  function ensureToastContainer() {
    let c = document.querySelector('.toast-container');
    if (!c) {
      c = document.createElement('div');
      c.className = 'toast-container';
      document.body.appendChild(c);
    }
    return c;
  }

  const ICONS = { success: '✓', error: '✕', warning: '!', info: 'i' };

  function showToast(type, message, title, duration) {
    const c = ensureToastContainer();
    const t = document.createElement('div');
    t.className = 'toast ' + (type || 'info');

    const ic = (type === 'error' ? '✕' : type === 'success' ? '✓' : type === 'warning' ? '⚠' : 'ℹ');

    t.innerHTML =
      '<div class="toast-icon">' + ic + '</div>' +
      '<div class="toast-body">' +
        (title ? '<div class="toast-title">' + escapeHtml(title) + '</div>' : '') +
        '<div class="toast-msg">' + escapeHtml(message) + '</div>' +
      '</div>';

    c.appendChild(t);
    duration = duration || 3500;
    setTimeout(() => {
      t.classList.add('removing');
      setTimeout(() => t.remove(), 300);
    }, duration);
  }

  // 替换原 alert
  window.tpAlert = function(msg, title) {
    if (typeof msg === 'object') {
      if (msg.success) showToast('success', msg.message || '操作成功', title || '成功');
      else showToast('error', msg.message || '操作失败', title || '失败');
    } else {
      showToast('info', String(msg), title);
    }
  };

  window.toast = {
    success: (m, t) => showToast('success', m, t),
    error: (m, t) => showToast('error', m, t),
    warning: (m, t) => showToast('warning', m, t),
    info: (m, t) => showToast('info', m, t)
  };

  // ============================================================
  // 3. HTML 转义
  // ============================================================
  function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    const d = document.createElement('div');
    d.textContent = String(text);
    return d.innerHTML;
  }
  window.escapeHtml = escapeHtml;

  // ============================================================
  // 4. API 封装
  // ============================================================
  async function api(url, options) {
    options = options || {};
    if (options.method && options.method !== 'GET' && !(options.body instanceof FormData)) {
      options.headers = Object.assign({ 'Content-Type': 'application/json' }, options.headers || {});
    }
    try {
      const r = await fetch(url, options);
      const ct = r.headers.get('content-type') || '';
      if (ct.includes('application/json')) return await r.json();
      return await r.text();
    } catch (e) {
      console.error('API Error:', url, e);
      showToast('error', '网络错误: ' + e.message, '请求失败');
      throw e;
    }
  }
  window.api = api;

  // ============================================================
  // 5. 数字动画
  // ============================================================
  function animateNumber(el, target, duration) {
    duration = duration || 1200;
    const start = parseInt(el.textContent) || 0;
    const diff = target - start;
    const startTime = performance.now();

    function step(now) {
      const elapsed = now - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.round(start + diff * eased).toLocaleString('zh-CN');
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  window.animateNumber = animateNumber;

  // ============================================================
  // 6. 通用 fetch + 渲染
  // ============================================================
  async function fetchJson(url) {
    try {
      const r = await fetch(url);
      return await r.json();
    } catch (e) {
      console.error('Fetch JSON Error:', url, e);
      return null;
    }
  }
  window.fetchJson = fetchJson;

  // ============================================================
  // 7. 主题切换按钮自动注入
  // ============================================================
  function injectThemeToggle() {
    if (document.querySelector('.theme-toggle')) return;
    const actions = document.querySelector('.topbar .topbar-actions, .topbar-actions');
    if (!actions) return;

    const btn = document.createElement('button');
    btn.className = 'theme-toggle';
    btn.title = '切换主题';
    btn.setAttribute('aria-label', '切换主题');
    btn.innerHTML =
      '<svg class="sun" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>' +
      '<svg class="moon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
    btn.addEventListener('click', toggleTheme);

    // 插在 user-dropdown 之前
    const userDropdown = actions.querySelector('.user-dropdown');
    if (userDropdown) actions.insertBefore(btn, userDropdown);
    else actions.appendChild(btn);

    updateThemeIcon(getTheme());
  }

  // ============================================================
  // 8. 通用 Sidebar 增强
  // ============================================================
  function enhanceSidebar() {
    const items = document.querySelectorAll('.nav-item[data-page]');
    items.forEach(item => {
      item.addEventListener('click', function() {
        const page = this.dataset.page;
        if (page) location.href = page + '.php';
      });
    });

    const toggle = document.querySelector('.toggle-sidebar');
    if (toggle) {
      toggle.addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('open');
      });
    }

    // 点击主区域关闭侧边栏（移动端）
    const main = document.querySelector('.main-content');
    if (main) {
      main.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
          const sb = document.getElementById('sidebar');
          if (sb && sb.classList.contains('open')) sb.classList.remove('open');
        }
      });
    }
  }

  // ============================================================
  // 9. 全局搜索
  // ============================================================
  let searchTimer = null;
  function initGlobalSearch() {
    const searchInput = document.getElementById('globalSearch');
    if (!searchInput) return;

    let dropdown = document.getElementById('globalSearchDropdown');
    if (!dropdown) {
      dropdown = document.createElement('div');
      dropdown.id = 'globalSearchDropdown';
      dropdown.className = 'global-search-dropdown';
      dropdown.style.cssText = 'position:absolute;top:calc(100% + 8px);left:0;right:0;background:var(--bg-elevated);border:1px solid var(--border);border-radius:var(--radius-lg);box-shadow:var(--shadow-xl);max-height:400px;overflow-y:auto;display:none;z-index:200;';
      searchInput.parentElement.style.position = 'relative';
      searchInput.parentElement.appendChild(dropdown);
    }

    searchInput.addEventListener('input', function() {
      clearTimeout(searchTimer);
      const q = this.value.trim();
      if (q.length < 1) { dropdown.style.display = 'none'; return; }
      searchTimer = setTimeout(() => doGlobalSearch(q, dropdown, searchInput), 250);
    });

    searchInput.addEventListener('focus', function() {
      if (this.value.trim().length >= 1) dropdown.style.display = 'block';
    });

    document.addEventListener('click', function(e) {
      if (!searchInput.parentElement.contains(e.target)) dropdown.style.display = 'none';
    });
  }

  async function doGlobalSearch(q, dropdown, input) {
    const res = await fetchJson('../../api/global_search.php?q=' + encodeURIComponent(q));
    if (!res) { dropdown.style.display = 'none'; return; }
    const teachers = res.teachers || [];
    const courses = res.courses || [];
    if (!teachers.length && !courses.length) {
      dropdown.innerHTML = '<div style="padding:24px;text-align:center;color:var(--text-tertiary);">没有找到结果</div>';
      dropdown.style.display = 'block';
      return;
    }
    let html = '';
    if (teachers.length) {
      html += '<div style="padding:8px 16px;font-size:0.75rem;color:var(--text-tertiary);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">教师 · ' + teachers.length + '</div>';
      teachers.forEach(t => {
        html += '<a href="teachers.php" style="display:flex;align-items:center;gap:10px;padding:10px 16px;color:var(--text-primary);text-decoration:none;border-bottom:1px solid var(--border);" onmouseover="this.style.background=\'var(--bg-muted)\'" onmouseout="this.style.background=\'transparent\'">' +
          '<div style="width:32px;height:32px;border-radius:50%;background:var(--gradient-primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0;">' + (t.name || '?').charAt(0) + '</div>' +
          '<div style="flex:1;min-width:0;">' +
            '<div style="font-weight:600;font-size:0.9rem;">' + escapeHtml(t.name) + '</div>' +
            '<div style="font-size:0.75rem;color:var(--text-tertiary);">' + escapeHtml(t.title || '') + ' · ' + escapeHtml(t.department_name || '') + '</div>' +
          '</div></a>';
      });
    }
    if (courses.length) {
      html += '<div style="padding:8px 16px;font-size:0.75rem;color:var(--text-tertiary);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">课程 · ' + courses.length + '</div>';
      courses.forEach(c => {
        html += '<a href="courses.php" style="display:flex;align-items:center;gap:10px;padding:10px 16px;color:var(--text-primary);text-decoration:none;border-bottom:1px solid var(--border);" onmouseover="this.style.background=\'var(--bg-muted)\'" onmouseout="this.style.background=\'transparent\'">' +
          '<div style="width:32px;height:32px;border-radius:var(--radius-sm);background:var(--gradient-cyan);color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">📚</div>' +
          '<div style="flex:1;min-width:0;">' +
            '<div style="font-weight:600;font-size:0.9rem;">' + escapeHtml(c.name) + '</div>' +
            '<div style="font-size:0.75rem;color:var(--text-tertiary);">' + escapeHtml(c.teacher_name || '') + ' · ' + escapeHtml(c.code || '') + '</div>' +
          '</div></a>';
      });
    }
    dropdown.innerHTML = html;
    dropdown.style.display = 'block';
  }
  window.doGlobalSearch = doGlobalSearch;

  // ============================================================
  // 10. 公告加载
  // ============================================================
  async function loadAnnouncement() {
    const res = await fetchJson('../../api/get_announcements.php?active=1');
    if (!res || !res.data || !res.data.length) return;
    const dismissed = JSON.parse(localStorage.getItem('tp_dismissed_ann') || '[]');
    const list = res.data.filter(a => !dismissed.includes(a.id));
    if (!list.length) return;
    const a = list[0]; // 显示最新一条
    const catEmoji = { 通知: '📌', 讲座: '🎤', 比赛: '🏆', 活动: '🎉' };
    const emoji = catEmoji[a.category] || '📢';
    const banner = document.createElement('div');
    banner.className = 'announcement-banner';
    banner.innerHTML =
      '<div class="icon">' + emoji + '</div>' +
      '<div class="body">' +
        '<div class="title">' + (a.pinned == 1 ? '📌 ' : '') + escapeHtml(a.title) + '</div>' +
        '<div class="text">' + escapeHtml(a.summary || (a.content || '').replace(/<[^>]+>/g, '').substring(0, 100)) + '</div>' +
      '</div>' +
      '<button class="close" aria-label="关闭">×</button>';
    banner.querySelector('.close').addEventListener('click', function() {
      banner.style.animation = 'fadeIn 0.3s reverse';
      setTimeout(() => banner.remove(), 280);
      const cur = JSON.parse(localStorage.getItem('tp_dismissed_ann') || '[]');
      cur.push(a.id);
      localStorage.setItem('tp_dismissed_ann', JSON.stringify(cur));
    });
    const content = document.querySelector('.content-area');
    if (content) content.insertBefore(banner, content.firstChild);
  }

  // ============================================================
  // 11. 模态框辅助
  // ============================================================
  window.openModal = function(id) {
    const m = document.getElementById(id);
    if (m) m.classList.add('show');
  };
  window.closeModal = function(id) {
    if (id) {
      const m = document.getElementById(id);
      if (m) m.classList.remove('show');
    } else {
      document.querySelectorAll('.modal-overlay.show').forEach(m => m.classList.remove('show'));
    }
  };

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-overlay.show').forEach(m => m.classList.remove('show'));
    }
  });

  // 点击遮罩关闭
  document.addEventListener('click', function(e) {
    if (e.target.classList && e.target.classList.contains('modal-overlay')) {
      e.target.classList.remove('show');
    }
  });

  // ============================================================
  // 初始化
  // ============================================================
  document.addEventListener('DOMContentLoaded', function() {
    injectThemeToggle();
    enhanceSidebar();
    initGlobalSearch();
    loadAnnouncement();
  });

  // 暴露
  window.TP = { toggleTheme, getTheme, setTheme, showToast, toast };
})();
