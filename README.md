# MEBMobAI

![PocketMine-MP](https://img.shields.io/badge/PocketMine--MP-5.0-blue)

![PHP](https://img.shields.io/badge/PHP-8.0%2B-purple)

![MEB交流群](https://img.shields.io/badge/MEB交流群-495262926-orange?style=flat-square\&logo=tencentqq)

![GitHub](https://img.shields.io/badge/GitHub-MEBMobAI-181717?style=flat-square\&logo=github)

强大的 PocketMine-MP 5 生物 AI 插件，包含原版生物和自定义生物的智能行为系统。

## 1. 功能特性

### 1.1. 核心功能

- ✅ **原版特性恢复**：亡灵白天燃烧等（按实体类名匹配，详见 1.2. 原版生物特性）
- ✅ **原版生物 AI 增强**：为原版生物添加智能追击、攻击、逃跑、击退等行为；长时间无法命中目标（攻击未命中或目标免疫）时自动切换目标
- ✅ **属性持久化**：自定义生物（AIEntity）的属性可实时修改，并在服务器重启后自动保留；原版生物受 PocketMine-MP 5 核心限制，通过 GUI 修改后的属性重启后会恢复配置默认值
- ✅ **自定义生物系统**：提供完整的自定义生物框架，支持持续行为（Behavior）与动作队列（Action）两套机制，可叠加原版式基础行为与学习策略行为
- ✅ **GUI 管理界面**：完整的图形化配置界面（需要 MEBForms）

### 1.2. 原版生物特性

> **适用实体说明**：截至 PocketMine-MP 5.44，核心内置的生物实体仅包含**僵尸（Zombie）、村民（Villager）、鱿鱼（Squid）与玩家（Human）**&#x56DB;类。骷髅、蜘蛛、末影人、苦力怕等生物虽已在客户端协议中定义（客户端具备对应的网络 ID 与模型），但核心未提供相应的服务端实体类，因此默认不会出现在服务器中。
>
> 下表列出的原版特性依据实体类名短名进行匹配，属于对相应实体类型的兼容性支持。特性是否生效，取决于服务器中是否存在对应的实体类；如需启用这些生物，可按 11. 扩展原版生物自行添加。

特性由 `VanillaMobTraits::applyVanillaTraits()` 按**实体类名短名**匹配后应用，完整清单如下：

| 特性    | 匹配的类名短名                                             | 效果                                                               |
| ----- | --------------------------------------------------- | ---------------------------------------------------------------- |
| 亡灵燃烧  | `Zombie`、`ZombieVillager`、`Husk`、`Skeleton`、`Stray` | 白天在阳光下燃烧；戴头盔可防护（每 tick 5% 几率损耗 1 点耐久，耐久耗尽头盔消失）；水中不燃烧             |
| 蜘蛛爬墙  | `Spider`、`CaveSpider`                               | 站在地面且贴着墙时，自动向上爬（水平 motion 不变，Y 方向设为 0.2）                         |
| 末影人传送 | `Enderman`                                          | 在水中或露天雨中受到溺水伤害（1.0）；每次受伤有 20% 几率随机传送（半径 32 格内，最多尝试 16 次寻找透明方块位置） |
| 苦力怕爆炸 | `Creeper`                                           | **预留接口，当前为空实现**，暂无实际效果                                           |

> **匹配规则说明**：上述特性按实体类名短名匹配。以 `MEB` 开头的自定义生物（如 `MEBZombie`）因类名不匹配，不会自动获得对应特性；如需启用，可将自定义类命名为 `Enderman`、`Spider` 等短名（网络 ID 仍可使用 `EntityIds::*`）。特性是否生效仅取决于类名，与网络 ID、外观及敌对性无关。

## 2. 安装

### 2.1. 前置要求

- PocketMine-MP 5.x
- PHP 8.0+
- MEBForms（可选，用于 GUI 功能）
- MEBWorldProtect（可选，一键启用/禁用生物行为）

### 2.2. 安装步骤

1. 下载插件 phar 文件
2. 插件放入 `plugins/` 目录
3. 重启服务器
4. 配置文件将自动生成在 `plugin_data/MEBMobAI/`

## 3. 配置文件

### 3.1. config.yml

全局显示与 AI 行为开关：

```yaml
health-bar: true        # 头顶血条
health-bar-state: true  # 血条下方的 AI 状态行
# 攻击不到目标时自动换目标：连续 fail-seconds 秒未命中即拉黑当前目标（默认 5 秒），
# blacklist-seconds 秒内不再选它（默认 10 秒）。中立生物愤怒反击不触发。
target-switch:
  enabled: true
  fail-seconds: 5
  blacklist-seconds: 10
```

### 3.2. vanilla_mob_ai.yml

配置原版生物属性：

```yaml
zombie:
  hostile: true  # 是否敌对生物。true=敌对，主动搜索并攻击目标；false=中立/友好，不主动攻击，但被生物攻击时若自身 damage > 0 则进入愤怒状态反击攻击者，自身 damage = 0 时只逃跑、不反击
  speed: 1.2  # 移动速度
  damage: 4.0  # 攻击伤害
  jump_height: 0.5  # 跳跃高度（0.5=1格）
  search_range: 16.0  # 目标搜索半径（格）
  attack_distance: 0.5  # 攻击距离（0.5=1格）
  target_types:  # 攻击目标，填写完整的 PHP 类名
    - "pocketmine\\player\\Player"
    - "pocketmine\\entity\\Villager"

```

**`target_types` 可用值**：填写完整的 PHP 类名（含命名空间），匹配采用 `instanceof`，因此填写父类会同时匹配其所有子类。常用类名如下：

| 类名                                    | 说明                             |
| ------------------------------------- | ------------------------------ |
| `pocketmine\player\Player`            | 玩家（仅生存模式可被攻击，创造 / 冒险 / 旁观模式忽略） |
| `pocketmine\entity\Human`             | 人类实体（包含玩家与 NPC）                |
| `pocketmine\entity\Zombie`            | 僵尸                             |
| `pocketmine\entity\Villager`          | 村民                             |
| `pocketmine\entity\Squid`             | 鱿鱼                             |
| `pocketmine\entity\WaterAnimal`       | 水生生物（包含鱿鱼）                     |
| `pocketmine\entity\Living`            | 所有生物（范围最广，包含玩家、原版生物与自定义生物）     |
| `MengBao\MEBMobAI\Entity\MEBZombie`   | 本插件注册的自定义僵尸                    |
| `MengBao\MEBMobAI\Entity\MEBVillager` | 本插件注册的自定义村民                    |
| `MengBao\MEBMobAI\Entity\MEBBat`      | 本插件注册的自定义蝙蝠                    |

> 留空（空数组）时默认只攻击玩家。也可填写其他插件注册的生物类名，前提是该类为 `Living` 的子类。`target_types` 只约束敌对生物的主动索敌；中立生物被攻击后的愤怒反击目标不受此限制。

### 3.3. custom_mob_ai.yml

配置自定义生物（AIEntity 子类）的属性。顶层键由类名决定：去掉 `MEB` 前缀并转小写，例如 `MEBZombie` → `zombie`、`MEBBat` → `bat`、`MEBVillager` → `villager`。

```yaml
zombie:
  speed: 1.0  # 移动速度
  attack_damage: 3.0  # 攻击伤害
  max_health: 20  # 最大血量
  jump_height: 0.5  # 跳跃高度
  hostile: true  # 扩展属性：敌对性
  target_types:  # 扩展属性：攻击目标类型（完整类名）
    - "pocketmine\\player\\Player"

```

- **基础属性**（`speed` / `attack_damage` / `max_health` / `jump_height`）：由本插件在生物生成时读取；若该生物已有存档数据，则优先使用存档值。
- **扩展属性**（`hostile` / `target_types`）：作为公开配置提供给上层插件读取使用。`getCustomAIConfig()` 是公开 API，任何插件都可读取这两个键并按自身逻辑处理。对自定义生物（AIEntity），本插件不在生成时读取这两个键去挂载基础 Behavior——该职责按约定由上层插件承担；Behavior 接口与基础实现本身仍由本插件提供。例如 MEBSpawner 创建自定义 AI 刷怪点时会据此设置基础 AI 的敌对性与攻击目标；未安装这类上层插件时，这两项不会产生效果。

## 4. AI 行为系统

### 4.1. 两套机制

自定义生物（AIEntity）的 AI 由**持续行为（Behavior）**&#x4E0E;**动作队列（Action）**&#x4E24;套机制协同驱动。Behavior 表达持续生效的行为意图，可多个叠加；Action 表达按顺序执行的一次性动作，逐步出队。二者按下面的顺序执行，后执行者覆盖先执行者写入的运动控制：

| 机制            | 接口         | 执行方式                      | 运动控制权            |
| ------------- | ---------- | ------------------------- | ---------------- |
| 持续行为 Behavior | `Behavior` | 每 tick 按数字从小到大依次执行所有激活的行为 | 数字大的后执行、后写入，最终生效 |
| 动作队列 Action   | `Action`   | 在行为链之后执行队首动作，完成后出队        | 最高，覆盖行为链         |

执行顺序与覆盖关系如下图：

```mermaid
flowchart TD
    subgraph BH["Behavior 链 · 持续行为，可多个叠加"]
        direction TB
        B["优先级 0 · MobAIComponent<br/>原版式基础行为"] -->|被覆盖| C["优先级 10 · ChaseAndAttackBehavior<br/>常规自定义行为"]
        C -->|被覆盖| D["优先级 20 · LearnedBehavior<br/>学习策略行为"]
    end

    A["每 tick"] --> B
    D -->|Action 执行时被覆盖| E["Action 队列<br/>执行队首动作，逐步出队"]
    E --> F["最终运动控制"]

    C -. "队列空时补入追击动作" .-> E
    D -. "注入路线 waypoint" .-> E
    E -. "队列清空后基础行为接管" .-> B
```

图中实线箭头是每 tick 的执行顺序，越靠后越能覆盖前面写入的运动；其中"Action 执行时被覆盖"表示优先级 20 的行为只在 Action 队列有动作正在执行时才被其覆盖——队列为空时不写入运动，此时由行为链（最终是优先级 20）的结果生效。虚线箭头是两层机制之间的协作：Behavior 可向 Action 队列注入动作，队列清空后又由优先级 0 的基础行为自动接管。因此二者是**叠加**关系，而不是互相抢占——无论是否编排动作，生物始终有行为驱动。

### 4.2. 持续行为 Behavior

`Behavior` 接口定义于本插件，实现 `update()`（每 tick 执行）、`getPriority()`、`isActive()`、`getName()` 四个方法。内置实现：

| 类                        | 优先级 | 说明                                         |
| ------------------------ | --- | ------------------------------------------ |
| `MobAIComponent`         | 0   | 原版式基础行为，同时支持原版生物与自定义生物                     |
| `ChaseAndAttackBehavior` | 10  | 动作队列为空时自动补入追击与攻击动作，测试指令 `/aitest chase` 使用 |
| `LearnedBehavior`        | 20  | 学习策略抽象基类，供上层插件继承；默认优先级 20                  |

通过 `addBehavior($behavior, $priority)` 挂载，可同时存在多个；`removeBehavior()` / `clearBehaviors()` 用于移除。同一行为实例重复挂载会自动去重。

> **职责边界**：Behavior 接口、上述实现与行为链执行逻辑均由本插件提供。但自定义生物（AIEntity）在生成时，本插件不自动挂载基础 Behavior——该职责按约定由上层插件承担；MEBSpawner 是一个已有实现，它在创建刷怪点时读取配置并挂载 `MobAIComponent` 与学习策略行为。原版生物的基础行为则由本插件自行挂载与驱动。

### 4.3. 动作队列 Action

`Action` 基类定义于本插件，实现 `execute()` 与 `getName()`。内置动作共 16 种，按用途分为：

- **移动**：`MoveToAction`、`FollowAction`、`MoveForwardAction`、`MoveBackwardAction`、`TurnToAction`、`JumpAction`、`StopAction`
- **飞行**：`FlyToAction`、`FlyUpAction`、`FlyDownAction`、`HoverAction`
- **攻击与防御**：`AttackAction`、`FleeFromAction`
- **其他**：`CircleAroundAction`、`RandomMoveAction`、`WaitAction`

队列默认上限 32，可通过 `setMaxActionQueueSize()` 调整；`addAction()` / `addActions()` 入队，`clearActions()` 清空，`getCurrentAction()` 查看当前动作。各动作的构造参数见 7.5. 与 7.6.

### 4.4. 原版生物 AI

- **敌对生物**：追击目标、自动攻击、愤怒状态
- **被动生物**：受攻击后逃跑并提速
- **中立生物**：被攻击后反击（愤怒状态，持续 20 秒）
- **智能寻路**：自动越过障碍物

原版生物的基础行为由本插件挂载，经 `MobAIManager` 调度器驱动，不经过自定义生物的动作队列，因此与上述两套机制相互独立。

## 5. 指令系统

### 5.1. 主指令

```
/mebma 或 /mebma gui - 打开 GUI 主菜单（需要 MEBForms）
/mebma spawn <生物ID> - 生成自定义生物
/mebma list - 列出已注册的自定义生物
/mebma remove <半径（格）> - 移除附近的自定义生物
```

### 5.2. 自定义 AI 动作测试指令

```
/aitest chase - 生成追击测试僵尸
/aitest patrol - 生成巡逻测试僵尸
/aitest demo - 演示动作队列
/aitest fly - 生成飞行测试蝙蝠
```

## 6. GUI 界面

### 6.1. 主菜单

- **配置目标生物**：配置视线所指的生物
- **附近的生物**：列出附近所有生物
- **生成自定义生物**：生成已注册的自定义生物
- **全局配置**：重载配置、清除 AI、查看统计

### 6.2. 配置生物界面

- **查看详细信息**：查看单个原版或自定义生物的生物属性、AI 状态、动作队列
- **修改属性**：实时调整单个原版或自定义生物的生命值、速度、攻击伤害
- **执行动作**：移动、跟随、攻击、随机移动等（仅自定义生物支持）
- **配置 AI**：设置敌对性、愤怒状态

### 6.3. AI 状态显示

- **已激活**：原版生物的 AI 正常运行
- **未激活**：原版生物未添加 AI 或 AI 被禁用
- **自定义 AI**：自定义生物的 AI，绿色表示已启用，红色表示已禁用

## 7. MEBMobAI API 文档

### 7.1. 为原版生物附加 AI

```php
use MengBao\MEBMobAI\Component\MobAIManager;
use pocketmine\entity\Living;

// 附加 AI 组件
MobAIManager::attachAI(
    $entity,          // Living 实体
    true,             // 是否敌对
    1.2,              // 移动速度
    4.0,              // 攻击伤害
    ["pocketmine\\player\\Player"],  // 目标类型
    0.5               // 跳跃高度
);

// 获取 AI 组件
$aiComponent = MobAIManager::getAI($entity);

// 设置目标
$aiComponent->setTarget($player);

// 设置愤怒状态
$aiComponent->setAngry(true, 400); // 愤怒 20 秒
```

### 7.2. 注册自定义生物

```php
use MengBao\MEBMobAI\Main;
use pocketmine\entity\EntityFactory;
use pocketmine\entity\EntityDataHelper;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\world\World;

// 注册实体
EntityFactory::getInstance()->register(
    MyCustomMob::class,
    function(World $world, CompoundTag $nbt): MyCustomMob {
        return new MyCustomMob(EntityDataHelper::parseLocation($nbt, $world), $nbt);
    },
    ['MyCustomMob']
);

// 注册到 MobRegistry
$plugin = Main::getInstance();
$plugin->getMobRegistry()->registerMob(
    'my_custom_mob',
    MyCustomMob::class,
    [
        'hostile' => true,
        'speed' => 1.5,
        'damage' => 5.0
    ]
);
```

### 7.3. 为自定义生物挂载持续行为

```php
use MengBao\MEBMobAI\Entity\AIEntity;
use MengBao\MEBMobAI\Behavior\ChaseAndAttackBehavior;

// 挂载行为，第二参数为优先级（默认 10）
$behavior = new ChaseAndAttackBehavior($entity, $player, 1.2, 3.0, 2.0, 2.5);
$entity->addBehavior($behavior, 10);

// 查询已挂载的行为（按优先级升序）
$behaviors = $entity->getBehaviors();

// 移除指定行为
$entity->removeBehavior($behavior);

// 清空全部行为
$entity->clearBehaviors();

// 设置单一行为（兼容旧接口：清空后以优先级 10 挂载）
$entity->setBehavior($behavior);

// 判断是否有自定义 AI 正在接管
if ($entity->hasActiveCustomAI()) {
    // ...
}
```

优先级约定：`0` 原版式基础行为、`10` 常规自定义行为、`20` 学习策略行为。

数字小的先往 `motion` 写入运动向量，数字大的后写入。由于后写入会覆盖先写入，所以**数字最大（优先级最高）的行为最终生效**。举例：优先级 `0` 写入"朝目标走"、优先级 `20` 写入"沿学习路线走"，两者写的是同一个 `motion`，`20` 最后写，所以最终沿路线走。状态文本同理：后执行的行为后写入 `setAIStateLabel()`，覆盖先写的，供血条状态行显示。

> **基础行为由上层插件挂载**：本插件提供 `MobAIComponent` 实现，但不自动挂到 AIEntity 上。上层插件（如 MEBSpawner）通过 `MobAIManager::attachAI()` 创建组件后，以 `addBehavior($component, 0)` 挂到实体。详见 4.2. 持续行为 Behavior 与 4.4. 原版生物 AI。


### 7.4. 自定义行为定义

实现 `Behavior` 接口需要四个方法：

```php
interface Behavior
{
    public function update(): void;      // 每 tick 执行
    public function getPriority(): int;  // 话语权重，越大越晚执行、最终生效
    public function isActive(): bool;    // 是否激活
    public function getName(): string;   // 名称，用于调试与统计
}
```

示例：一个在队列为空时注入移动动作的行为

```php
use MengBao\MEBMobAI\Behavior\Behavior;
use MengBao\MEBMobAI\Action\MoveToAction;
use MengBao\MEBMobAI\Entity\AIEntity;
use pocketmine\entity\Entity;

class PatrolBehavior implements Behavior
{
    private AIEntity $entity;
    private Entity $target;
    private int $cooldown = 0;

    public function __construct(AIEntity $entity, Entity $target)
    {
        $this->entity = $entity;
        $this->target = $target;
    }

    public function update(): void
    {
        if ($this->cooldown > 0) {
            $this->cooldown--;
            return;
        }
        if ($this->target->isClosed()) {
            return;
        }
        if ($this->entity->getActionQueueSize() === 0) {
            $this->entity->addAction(new MoveToAction($this->target, 1.2, 2.0));
            $this->entity->setAIStateLabel('巡逻中');
            $this->cooldown = 100;
        }
    }

    public function getPriority(): int { return 10; }
    public function isActive(): bool { return true; }
    public function getName(): string { return 'Patrol'; }
}

// 挂载
$entity->addBehavior(new PatrolBehavior($entity, $player), 10);
```

该示例体现了 4.1. 所述的协作关系：Behavior 负责判断时机并写入状态，具体运动交给注入的动作队列执行。

> 学习策略可继承 `LearnedBehavior` 抽象基类，它已实现构造函数、`getPriority()`（返回 20）与 `isActive()`，只需实现 `update()` 与 `getName()`。

### 7.5. 为自定义生物配置动作队列

```php
use MengBao\MEBMobAI\Entity\AIEntity;
use MengBao\MEBMobAI\Action\MoveToAction;
use MengBao\MEBMobAI\Action\AttackAction;
use MengBao\MEBMobAI\Action\WaitAction;

// 添加动作到队列
$entity->addAction(new MoveToAction($player, 1.0, 2.0));
$entity->addAction(new WaitAction(40)); // 等待 2 秒
$entity->addAction(new AttackAction($player, 3));

// 清空动作队列
$entity->clearActions();

// 获取当前动作
$currentAction = $entity->getCurrentAction();
```

### 7.6. 自定义动作定义

创建自定义动作需要继承 `Action` 基类：

```php
use MengBao\MEBMobAI\Action\Action;
use MengBao\MEBMobAI\Entity\AIEntity;

class MyCustomAction extends Action
{
    private string $message;
    private int $duration;

    public function __construct(string $message, int $duration = 60)
    {
        $this->message = $message;
        $this->duration = $duration;
        $this->ticksRemaining = $duration;
    }

    /**
     * 执行动作
     * @return bool true 表示动作完成，false 表示继续执行
     */
    public function execute(AIEntity $entity): bool
    {
        // 检查是否完成
        if ($this->ticksRemaining <= 0) {
            $this->completed = true;
            return true;
        }

        // 执行动作逻辑
        if ($this->ticksRemaining === $this->duration) {
            // 第一次执行
            $entity->getWorld()->addParticle($entity->getPosition(), new \pocketmine\world\particle\HeartParticle());
        }

        // 每 tick 的逻辑
        $entity->setRotation($entity->getLocation()->yaw + 5, 0);

        $this->ticksRemaining--;
        return false;
    }

    /**
     * 重置动作状态
     */
    public function reset(): void
    {
        parent::reset();
        $this->ticksRemaining = $this->duration;
    }

    /**
     * 获取动作名称
     */
    public function getName(): string
    {
        return "MyCustomAction";
    }
}
```

#### 7.6.1. Action 基类方法

```php
abstract class Action
{
    protected bool $completed = false;
    protected int $ticksRemaining = 0;

    /**
     * 执行动作（必须实现）
     * @return bool true=动作完成，false=继续执行
     */
    abstract public function execute(AIEntity $entity): bool;

    /**
     * 获取动作名称（必须实现）
     */
    abstract public function getName(): string;

    /**
     * 检查动作是否完成
     */
    public function isCompleted(): bool;

    /**
     * 重置动作状态
     */
    public function reset(): void;
}
```

#### 7.6.2. 动作执行流程

1. 通过 `addAction()` 将动作加入队列
2. `AIEntity::entityBaseTick()` 每 tick 调用 `updateActions()`
3. 当前无动作或已完成时，从队列取出下一个并调用 `reset()`
4. 调用当前动作的 `execute()` 执行
5. 动作在 `execute()` 内自行标记完成，下一 tick 取出下一个动作
6. 未完成时下一 tick 继续执行当前动作

#### 7.6.3. 内置动作列表

```php
// 移动类
new MoveToAction($target, $speed, $minDistance)     // 移动到目标位置或实体
new FollowAction($target, $speed, $followDistance)  // 持续跟随并保持距离
new MoveForwardAction($speed, $duration)            // 前进
new MoveBackwardAction($speed, $duration)           // 后退
new TurnToAction($target, $turnSpeed)               // 转向目标
new JumpAction($jumpHeight)                         // 跳跃
new StopAction()                                    // 停止水平移动

// 飞行类
new FlyToAction($target, $speed, $minDistance)      // 飞向目标
new FlyUpAction($speed, $duration)                  // 上升
new FlyDownAction($speed, $duration)                // 下降
new HoverAction($duration)                          // 悬停

// 攻击与防御
new AttackAction($target, $damage, $range)                    // 攻击目标
new FleeFromAction($target, $speed, $duration, $safeDistance) // 远离目标

// 其他
new CircleAroundAction($target, $radius, $speed, $duration) // 绕目标盘旋
new RandomMoveAction($duration, $speed)             // 随机方向移动
new WaitAction($ticks)                              // 等待
```

### 7.7. 检查生物行为权限（MEBWorldProtect 集成）

```php
use MengBao\MEBMobAI\Component\MobAIManager;

// 检查生物是否可以行动
if (MobAIManager::canMobBehave($entity)) {
    // 执行 AI 逻辑
}
```

## 8. 自定义生物示例

### 8.1. MEBZombie（地面行走生物）

```php
class MEBZombie extends WalkingEntity
{
    protected function getDefaultSpeed(): float { return 1.0; }
    protected function getDefaultAttackDamage(): float { return 3.0; }
    protected function getDefaultMaxHealth(): int { return 20; }
}
```

### 8.2. MEBBat（飞行生物）

```php
class MEBBat extends FlyingEntity
{
    protected function getDefaultSpeed(): float { return 1.2; }
    protected function getDefaultMaxHealth(): int { return 6; }
}
```

## 9. 技术细节

### 9.1. AI 更新流程

1. **MobAIManager::updateAll()** - 每 tick 调用
2. **MobAIComponent::update()** - 更新单个 AI
   - 应用原版特性（燃烧、爬墙等）
   - 检查击退冷却
   - 更新目标检测
   - 执行移动/攻击/逃跑逻辑
3. **AIEntity::entityBaseTick()** - 自定义生物更新
   - 按优先级升序执行行为链
   - 执行动作队列（拥有最高运动控制权）

### 9.2. 属性持久化

自定义生物（AIEntity）通过重写 `saveNBT()` / `initEntity()` 把属性写入 NBT 标签，重启后恢复：

- `MaxHealth` - 最大血量
- `Health` - 当前血量
- `MovementSpeed` - 移动速度
- `AttackDamage` - 攻击伤害

优先从 NBT 加载，未找到则使用配置文件默认值。

> 原版生物由 PocketMine-MP 核心管理，其 `saveNBT()` 只保存 `Health`，不保存速度/攻击伤害/最大血量，因此通过 GUI 修改的原版生物属性在重启后会恢复配置默认值。自定义生物不受此限制。

### 9.3. 击退机制

为避免 AI 覆盖击退效果：

1. 生物受击时设置 10 tick 击退冷却
2. 冷却期间跳过 AI 更新
3. 保证原版击退方向正确

## 10. 性能优化

- **区块检测**：AI 只在加载的区块中更新
- **目标缓存**：减少重复的目标搜索
- **动作队列**：高效的顺序执行
- **NBT 优化**：只在必要时保存数据

## 11. 扩展原版生物

PocketMine-MP 5.44 核心内置的生物实体仅包含**僵尸 / 村民 / 鱿鱼 / 玩家**四类。末影人、蜘蛛、骷髅等生物仅定义于客户端协议层，核心未提供对应的服务端实体类，需由服务器管理员自行添加。客户端协议已包含这些生物的模型与网络 ID（`EntityIds` 中共 136 个，含 `ENDERMAN` / `SPIDER` / `SKELETON` / `CREEPER` 等），因此只需编写服务端类并复用对应网络 ID，客户端即可正常渲染，无需额外资源包。

以下步骤以末影人为例，可参照已有的 `MEBZombie.php`：

1. **创建实体类**：新建一个类继承 `WalkingEntity`，重写 `getNetworkTypeId()` 返回 `EntityIds::ENDERMAN`。客户端将依据该网络 ID 渲染为末影人。
2. **调整属性**：按需重写 `getInitialSizeInfo()`（末影人约 1.9×0.6）、`getDefaultSpeed()`、`getDefaultAttackDamage()`、`getDefaultMaxHealth()`。
3. **注册实体**：在插件 `onEnable()` 中使用 `EntityFactory::getInstance()->register()` 注册，并提供从 NBT 还原位置的创建闭包；同时通过 `Main::getInstance()->getMobRegistry()->registerMob()` 注册到本插件的注册表，配置血量 / 速度 / 伤害等属性。
4. **添加配置**：在 `custom_mob_ai.yml` 中添加对应配置段。
5. **生成验证**：使用 `/mebma spawn <注册ID>` 生成，或通过刷怪点插件的自定义 AI 刷怪点生成。

注意事项：

- **类名决定特性**：如需自动获得「原版生物特性」中的行为（如末影人遇水传送），请将类命名为 `Enderman`，以匹配 `applyVanillaTraits()` 中按类名短名匹配的分支。该匹配与网络 ID 无关；采用 `MEBEnderman` 等其他类名时不会自动匹配，需自行实现相应行为。
- **行为由服务端类决定**：模型由客户端渲染，移动 / 攻击 / 目标选择等逻辑由服务端类与 MEBMobAI 框架共同实现，两者需保持一致。
- **属性持久化**：自定义生物通过 `saveNBT()` / `initEntity()` 保存属性，重启后可恢复；原版生物受核心限制，无法保留，详见 9.2. 属性持久化。
