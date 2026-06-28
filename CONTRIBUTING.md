# 贡献指南

## 🎯 这个项目的目标

> 让任何一所高校都能在 **2 小时内** 部署一套完整的教师资料查询系统。

如果你认同这个目标，欢迎贡献代码 / 文档 / 测试。

---

## 🐛 报告 Bug

提交 Issue 时请包含：
1. **环境信息**：PHP 版本、MySQL 版本、Apache/Nginx 版本
2. **复现步骤**：完整操作流程
3. **预期行为 vs 实际行为**
4. **截图 / 错误日志**（如果适用）

---

## 💡 提交代码

### 工作流程

```bash
# 1. Fork 仓库
# 2. 创建特性分支
git checkout -b feat/your-feature

# 3. 提交代码
git commit -m "feat: 新增XXX功能"

# 4. 推送到你的 Fork
git push origin feat/your-feature

# 5. 创建 Pull Request
```

### 提交规范（Conventional Commits）

```
feat:     新功能
fix:      修复 bug
docs:     文档变更
style:    代码格式（不影响功能）
refactor: 重构
test:     测试相关
chore:    构建 / 工具链变更
```

### 代码规范

- PHP 使用 PSR-12 编码风格
- 函数名使用 `snake_case`
- 数据库字段使用 `snake_case`
- 前端 JS 使用 ES6+
- 所有用户可见的字符串走 i18n（暂未实现，先写中文）

---

## 🧪 本地测试

```bash
# 单元测试（待补充）
php tests/run.php

# 数据库迁移
mysql -u root -p < sql/init_db.sql
```

---

## 📋 待办清单

参见 [README.md](README.md#roadmap) 的 Roadmap 部分。

---

## ❓ 问题？

直接开 Issue 讨论，**不要害羞** 🌿