<?php

declare(strict_types=1);

namespace MengBao\MEBMobAI\Behavior;

use MengBao\MEBMobAI\Entity\AIEntity;

/**
 * 学习策略行为基类（Step 3 扩展点）。
 *
 * Step 1 / Step 2 只负责样本采集与群体记忆，不生成策略。
 * 后续具体学习策略继承本类，通过：
 *     $entity->addBehavior($strategy, 20);
 * 注入。优先级 20 高于原版基础 Behavior(0)，但低于手动编排的动作队列。
 */
abstract class LearnedBehavior implements Behavior
{
    protected AIEntity $entity;

    public function __construct(AIEntity $entity)
    {
        $this->entity = $entity;
    }

    public function getPriority(): int
    {
        return 20;
    }

    public function isActive(): bool
    {
        return true;
    }

    abstract public function getName(): string;
}
