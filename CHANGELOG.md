# MEBMobAI 更新日志

![PocketMine-MP](https://img.shields.io/badge/PocketMine--MP-5.0-blue)

![PHP](https://img.shields.io/badge/PHP-8.0%2B-purple)

![MEB交流群](https://img.shields.io/badge/MEB交流群-495262926-orange?style=flat-square\&logo=tencentqq)



---

## v1.0.3

本次更新为自定义 AI 生物加入**实时 AI 状态显示**，便于直观了解其当前行为；同时为敌对生物新增**目标自动切换**，避免持续追击无法命中的目标。

### ✨ 新增

- **目标自动切换**：敌对生物锁定目标后若连续一段时间无法命中（攻击未命中、目标免疫或被保护插件拦截），自动将该目标加入短期黑名单并改选其他目标。由 `config.yml` → `target-switch` 控制：`enabled`（默认 `true`）、`fail-seconds`（默认 5 秒）、`blacklist-seconds`（默认 10 秒）。中立生物愤怒反击的目标不参与切换。
- **头顶状态行**：在自定义 AI 生物的血条下方显示当前状态，随行为实时变化（原版生物不显示）——
  - `§b寻路中`：正在沿学习路线移动（含跳跃、翻越地形）
  - `§c追击`：已锁定目标并正在追赶
  - `§c愤怒`：中立生物遭到攻击后的反击状态
  - `§e逃跑`：中立生物受击后的短暂撤离
  - `§7巡逻`：无目标时的巡游
- **状态上报接口**：`AIEntity` 新增 `setAIStateLabel()` / `getAIStateLabel()`，各 Behavior 每 tick 上报自身状态；高优先级行为可覆盖低优先级，使「寻路中」优先于「追击」显示。外部插件也可据此注入自定义状态文本。
- **状态显示开关**：`config.yml` 新增 `health-bar-state`（默认 `true`），关闭后只显示血量，需同时将 `health-bar` 设为 `true`。

### 🐛 修复

- **受击加速不再叠加**：修复被动生物连续受击时逃跑速度指数增长（1.0→1.5→2.25→3.375…）导致移动速度持续增大的问题。现在只在首次受击时提速一次，连续受击仅延长逃跑时间，逃跑结束后精确还原原始速度。

### 🔧 改进

- **时间配置统一为秒**：`target-switch` 的 `fail-ticks` / `blacklist-ticks` 改为 `fail-seconds` / `blacklist-seconds`（秒），内部自动换算为 tick；旧 tick 键名仍兼容。

### 📌 兼容性

- 配置兼容：旧配置无需改动，新增的 `health-bar-state` 默认开启、`target-switch` 使用内置默认值。
