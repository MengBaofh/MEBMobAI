# MEBMobAI 更新日志

[![PocketMine-MP](https://img.shields.io/badge/PocketMine--MP-5.0-blue)](https://github.com/pmmp/PocketMine-MP)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-purple)](https://www.php.net/)
[![MEB交流群](https://img.shields.io/badge/MEB交流群-495262926-orange?style=flat-square&logo=tencentqq)](https://qun.qq.com/universal-share/share?ac=1&authKey=HJqOZiQeXeja5NyPiqbfbPPRGX6UdRYf%2FZ8jxAr5B52Bl8a2L4ZqpgQ4%2FZ2JTQ%2BG&busi_data=eyJncm91cENvZGUiOiI0OTUyNjI5MjYiLCJ0b2tlbiI6Imh4Q01pWkpkQVgvekFSK0cwbTJjWU5xdHFBMGJJN01qQVN6SmhRMUZHTmcwRzNBOXpvdlArcW1EaTRNcFI1MEsiLCJ1aW4iOiI4MjU1ODUzOTgifQ%3D%3D&data=_H46ENc_fxiIeBZm8xNKqFoGMVQ2ZbAayO2_xLQ7-24neRXx2M6uoWZqOCk2iPBw_MgYalDv4PNB8uOLvhl3ww&svctype=4&tempid=h5_group_info)

---

## v1.0.3

本次更新为生物头顶信息加入**实时 AI 状态显示**，让每个生物当前在做什么一目了然。

### ✨ 新增

- **头顶状态行**：在血条下方显示生物当前状态，随行为实时变化——
  - `§b寻路中`：正在沿学习路线移动（含跳跃、翻越地形）
  - `§c追击`：已锁定目标并正在追赶
  - `§c愤怒`：中立生物遭到攻击后的反击状态
  - `§e逃跑`：中立生物受击后的短暂撤离
  - `§7巡逻`：无目标时的闲逛
- **状态上报接口**：`AIEntity` 新增 `setAIStateLabel()` / `getAIStateLabel()`，各 Behavior 每 tick 上报自己的状态；高优先级行为可覆盖低优先级，实现「寻路中」盖过「追击」。外部插件也可据此注入自定义状态文本。
- **状态显示开关**：`config.yml` 新增 `health-bar-state`（默认 `true`），关闭后只显示血量。需 `health-bar` 也为 `true`。

### 📌 兼容性

- 配置兼容：旧配置无需改动，新增的 `health-bar-state` 默认开启。

---

## v1.0.2

本次更新围绕「行为链架构」重构，为自定义生物的**学习与扩展行为**打好底层基础，同时统一了血条显示与目标类型配置。

### ✨ 新增

- **行为链系统（Behavior Chain）**：生物可同时挂载多个行为，按优先级从低到高依次执行，高优先级行为可覆盖低优先级的运动控制。优先级约定：
  - `0` — 原版式基础行为（`MobAIComponent`）
  - `10` — 常规自定义行为（如 `ChaseAndAttackBehavior`）
  - `20` — 学习策略行为（`LearnedBehavior`）
  - 手动动作队列始终拥有最高控制权
- **血条统一管理器**：所有由本插件接管 AI 的生物头顶显示血量，颜色随血量从绿 → 黄 → 红变化。由 `config.yml` → `health-bar`（默认 `true`）全局控制，重载配置即时生效。
- **目标类型配置**：`custom_mob_ai.yml` 新增 `target_types`，可指定敌对生物自动攻击的目标类型；默认僵尸会攻击**玩家和村民**，创造模式玩家不会被攻击。
- **目标复用接口**：`MobAIComponent` 新增 `getTarget()` / `getTargetTypes()`，让上层行为直接复用基础行为已锁定的目标——怪在追谁，上层行为就接着追谁，不再重复搜索、也不再只认玩家。
- **行为基类开放**：`Behavior` / `LearnedBehavior` 接口与基类正式提供，供其他插件注入自定义或学习策略行为。

### 🔧 改进

- **动作队列扩容**：自定义生物动作队列最大容量由 **10 → 32**，满足一次性批量注入大量动作（如路径点导航）的需求。
- **运动控制权让位**：自定义 AI（动作队列 / 行为链）正在工作时，基础行为层自动让位，不再用 `setMotion()` 覆盖队列动作；队列清空后基础行为自动恢复，保证「不编排也会动」。
- **职责边界厘清**：本插件只提供 Behavior 接口与实现，**不再自动**给自定义生物挂载基础行为；具体挂哪些行为交由使用方（上层插件）自行决定，各司其职。

### 📌 兼容性

- 配置兼容：旧配置无需改动即可加载；新增的 `health-bar`、`target_types` 使用默认值。
- GUI 需 MEBForms 支持。

---

## v1.0.1

- 初始公开版本：原版生物特性恢复（僵尸 burn、蜘蛛爬墙、末影人遇水传送）、原版生物 AI 增强、自定义生物动作系统、属性持久化、GUI 管理界面。
