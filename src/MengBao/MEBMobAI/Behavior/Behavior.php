<?php

declare(strict_types=1);

namespace MengBao\MEBMobAI\Behavior;

/**
 * 持续行为接口。
 *
 * 一条 Behavior 代表一种"持续生效"的行为意图（原版式基础行为、学习策略行为等）。
 * AIEntity 每 tick 按 priority 升序执行所有 active 的 Behavior：
 *   - 低优先级先跑（基础层），高优先级后跑（增强层，可覆盖运动控制）
 *   - 动作队列 Action 在行为链之后执行，拥有最高运动控制权
 *
 * 这样原版行为与学习行为是"叠加"关系，而不是互相抢占。
 */
interface Behavior
{
    /** 每 tick 调用一次 */
    public function update(): void;

    /** 优先级，数字越大越晚执行（越能覆盖前面写入的运动） */
    public function getPriority(): int;

    /** 当前是否处于激活状态 */
    public function isActive(): bool;

    /** 行为名称，用于调试与统计 */
    public function getName(): string;
}
