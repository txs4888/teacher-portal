<?php
/**
 * 校园全景地图 - 直接跳转到 720yun 全景图
 * 数据源：https://www.720yun.com/m/1ddmf5byuef?scene_id=10780
 */
require_once '../common/auth.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>校园全景地图 - 教师资料查询系统</title>
  <link rel="stylesheet" href="../../css/style.css">
  <style>
    body {
      background: url('../../images/1.jpg') center/cover no-repeat fixed;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      margin: 0;
    }
    /* 背景遮罩：加深原图让卡片更清晰 */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.45);
      z-index: 0;
    }

    .map-card {
      max-width: 560px;
      width: 100%;
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
      padding: 50px 40px;
      text-align: center;
      animation: fadeIn 0.6s ease-out;
      position: relative;
      z-index: 1;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .map-icon {
      width: 100px;
      height: 100px;
      margin: 0 auto 24px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 52px;
      box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4); }
      50% { transform: scale(1.05); box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6); }
    }

    .map-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: #1e293b;
      margin: 0 0 12px;
    }

    .map-subtitle {
      font-size: 1rem;
      color: #64748b;
      margin: 0 0 32px;
      line-height: 1.6;
    }

    .map-features {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 12px;
      margin: 0 0 32px;
    }

    .feature-item {
      background: rgba(102, 126, 234, 0.08);
      padding: 14px 10px;
      border-radius: 12px;
      font-size: 0.85rem;
      color: #475569;
    }

    .feature-item .emoji {
      font-size: 24px;
      display: block;
      margin-bottom: 6px;
    }

    .map-actions {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .btn-primary {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 16px 32px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.3s;
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(102, 126, 234, 0.6);
    }

    .btn-secondary {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 12px 24px;
      background: white;
      color: #475569;
      border: 1.5px solid #e2e8f0;
      border-radius: 12px;
      font-size: 0.95rem;
      font-weight: 500;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.3s;
    }

    .btn-secondary:hover {
      border-color: #667eea;
      color: #667eea;
      background: rgba(102, 126, 234, 0.04);
    }

    .map-tip {
      margin-top: 24px;
      padding: 14px 18px;
      background: rgba(245, 158, 11, 0.08);
      border-left: 3px solid #f59e0b;
      border-radius: 8px;
      font-size: 0.85rem;
      color: #92400e;
      text-align: left;
    }

    .map-tip b { color: #b45309; }

    .back-link {
      position: fixed;
      top: 20px;
      left: 20px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 10px 18px;
      background: rgba(255, 255, 255, 0.95);
      color: #1e293b;
      border-radius: 24px;
      font-size: 0.9rem;
      font-weight: 500;
      text-decoration: none;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      transition: all 0.2s;
      z-index: 10;
    }

    .back-link:hover {
      background: white;
      transform: translateX(-2px);
    }
  </style>
</head>
<body>
  <a href="#" class="back-link" id="backLink">← 返回</a>

  <div class="map-card">
    <div class="map-icon">🗺️</div>
    <h1 class="map-title">校园全景地图</h1>
    <p class="map-subtitle">
      360° 全景浏览吉林师范大学校园风光<br>
      点击下方按钮进入全景地图
    </p>

    <div class="map-features">
      <div class="feature-item">
        <span class="emoji">🏛️</span>
        教学楼
      </div>
      <div class="feature-item">
        <span class="emoji">🌳</span>
        校园风景
      </div>
      <div class="feature-item">
        <span class="emoji">📍</span>
        校园位置
      </div>
    </div>

    <div class="map-actions">
      <a href="https://www.720yun.com/m/1ddmf5byuef?scene_id=10780" target="_blank" rel="noopener" class="btn-primary">
        🗺️ 打开校园全景地图
      </a>
      <button class="btn-secondary" onclick="copyMapLink()">
        📋 复制地图链接
      </button>
    </div>

    <div class="map-tip">
      💡 <b>提示：</b>地图将在新窗口打开，支持鼠标拖动、滚轮缩放，全方位浏览校园
    </div>
  </div>

  <script>
    function copyMapLink() {
      const url = 'https://www.720yun.com/m/1ddmf5byuef?scene_id=10780';
      navigator.clipboard.writeText(url).then(() => {
        const btn = event.target;
        const orig = btn.innerHTML;
        btn.innerHTML = '✅ 已复制';
        btn.style.background = 'rgba(16, 185, 129, 0.1)';
        btn.style.color = '#059669';
        setTimeout(() => {
          btn.innerHTML = orig;
          btn.style.background = '';
          btn.style.color = '';
        }, 2000);
      }).catch(() => {
        // fallback
        const ta = document.createElement('textarea');
        ta.value = url;
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        alert('已复制地图链接');
      });
    }

    // 返回按钮逻辑
    (function() {
      var backLink = document.getElementById('backLink');
      if (!backLink) return;

      backLink.addEventListener('click', function(e) {
        e.preventDefault();

        // 情况 1：有历史记录 且 不是被 window.open 打开的（不是新窗口）
        if (window.history.length > 1 && window.opener === null) {
          window.history.back();
          return;
        }

        // 情况 2：新窗口打开（window.opener 是父窗口）
        if (window.opener) {
          try {
            window.opener.focus();
          } catch (err) {}
          window.close();
          return;
        }

        // 情况 3：兑底方案：跳转到首页（登录页）
        window.location.href = '../../index.html';
      });

      // 验证 3s 后如果还在本页（说明历史不可用），调整按钮文字提示
      setTimeout(function() {
        if (window.history.length <= 1) {
          backLink.title = '返回首页';
          backLink.setAttribute('aria-label', '返回首页');
        }
      }, 100);
    })();
  </script>
</body>
</html>