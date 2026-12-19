<?php

declare(strict_types=1);

namespace MengBao\MEBMobAI\Component;

use pocketmine\entity\Living;
use pocketmine\utils\Config;

/**
 * 生物血条管理器
 *
 * 统一维护所有由 MEBMobAI 接管 AI 的生物头顶血条。
 * 通过 config.yml 的 health-bar 开关全局控制是否显示。
 */
final class HealthBarManager
{
    /** @var array<int, Living> 已注册血条的生物 */
    private static array $entities = [];

    private static bool $enabled = true;
    private static ?Config $config = null;

    /** 由 Main 在启用时调用，注入配置 */
    public static function init(Config $config): void
    {
        self::$config = $config;
        self::$enabled = (bool)$config->get("health-bar", true);
    }

    /** 重新读取配置开关 */
    public static function reload(): void
    {
        if (self::$config !== null) {
            self::$config->reload();
            self::$enabled = (bool)self::$config->get("health-bar", true);
        }
    }

    public static function isEnabled(): bool
    {
        return self::$enabled;
    }

    /**
     * 注册一个生物显示血条。关闭开关时不注册。
     */
    public static function attach(Living $entity): void
    {
        if (!self::$enabled || $entity instanceof \pocketmine\player\Player) {
            return;
        }
        self::$entities[$entity->getId()] = $entity;
        self::refresh($entity);
    }

    /** 移除单个生物的血条注册 */
    public static function detach(int $entityId): void
    {
        unset(self::$entities[$entityId]);
    }

    /**
     * 每 tick 调用：刷新血条，清理失效实体。
     */
    public static function updateAll(): void
    {
        foreach (self::$entities as $id => $entity) {
            if ($entity->isClosed() || !$entity->isAlive()) {
                unset(self::$entities[$id]);
                continue;
            }
            self::refresh($entity);
        }
    }

    /** 刷新单个实体的血条 nameTag */
    private static function refresh(Living $entity): void
    {
        if (!$entity->isAlive()) {
            return;
        }
        $hp = (int)ceil($entity->getHealth());
        $max = $entity->getMaxHealth();
        $color = $hp <= $max / 4 ? '§c' : ($hp <= $max / 2 ? '§e' : '§a');
        $entity->setNameTag("{$color}❤ {$hp}/{$max}");
        $entity->setNameTagVisible(true);
        $entity->setNameTagAlwaysVisible(true);
    }

    /** 清空全部注册（插件卸载时调用） */
    public static function clearAll(): void
    {
        self::$entities = [];
    }

    public static function getCount(): int
    {
        return count(self::$entities);
    }
}
