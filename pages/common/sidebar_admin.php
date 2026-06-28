<?php
/**
 * 统一管理端侧边栏组件
 * 用法：
 *   require_once __DIR__ . '/../common/sidebar_admin.php';
 *   renderAdminSidebar('当前页面文件名');
 *
 * 自动处理 active 状态
 */
if (!function_exists('renderAdminSidebar')) {
  function renderAdminSidebar($currentPage = 'dashboard.php') {
    $navItems = [
      ['dashboard', '📊', '控制台'],
      ['teachers', '👨‍🏫', '教师管理'],
      ['courses', '📚', '课程管理'],
      ['departments', '🏛️', '院系管理'],
      ['users', '👥', '用户管理'],
    ];
    $opItems = [
      ['announcements', '📢', '公告管理'],
      ['logs', '📋', '操作日志'],
    ];
    ?>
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
          <div class="user-avatar"><?php echo mb_substr($_SESSION['real_name'] ?? '管', 0, 1); ?></div>
          <div class="user-details">
            <div class="name"><?php echo htmlspecialchars($_SESSION['real_name'] ?? '管理员'); ?></div>
            <div class="role">🛡️ 系统管理员</div>
          </div>
        </div>
      </div>
      <nav class="sidebar-nav">
        <div class="nav-section">
          <div class="nav-section-title">数据中心</div>
          <?php foreach ($navItems as $it): ?>
            <div class="nav-item<?php echo $currentPage === $it[0].'.php' ? ' active' : ''; ?>" data-page="<?php echo $it[0]; ?>">
              <span class="icon"><?php echo $it[1]; ?></span> <?php echo $it[2]; ?>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">运营</div>
          <?php foreach ($opItems as $it): ?>
            <div class="nav-item<?php echo $currentPage === $it[0].'.php' ? ' active' : ''; ?>" data-page="<?php echo $it[0]; ?>">
              <span class="icon"><?php echo $it[1]; ?></span> <?php echo $it[2]; ?>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">其他</div>
          <div class="nav-item" onclick="window.open('../common/campus_map.php','_blank')">
            <span class="icon">🗺️</span> 校园地图
          </div>
          <div class="nav-item" onclick="location.href='../common/logout.php'">
            <span class="icon">🚪</span> 退出系统
          </div>
        </div>
      </nav>
      <div class="sidebar-footer">
        <button class="logout-btn" onclick="location.href='../common/logout.php'">
          <span class="icon">🚪</span> 退出系统
        </button>
      </div>
    </aside>
    <?php
  }
}