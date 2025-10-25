<?php

namespace App\Entities;

class Player
{
    public function __construct(
        private string $name,
        private int $health,
        private int $maxHealth,
        private int $attack,
        private int $defense,
        private int $level,
        private int $acquiredExp,
        private int $nextLevelExpReq,
        private array $inventory = []
    ) {}

    public function nextLevel(): bool
    {
        // Next Level Function made such that if the player defeats a boss that give lots of exp it still levels up so that
        // is why we implemented a while loop
        $leveledUp = false;
        while ($this->acquiredExp >= $this->nextLevelExpReq) {
            $this->level++;
            $this->acquiredExp = $this->acquiredExp - $this->nextLevelExpReq;
            $this->nextLevelExpReq = $this->nextLevelExpReq * 1.5;
            $this->maxHealth += 10;
            $this->attack += 2;
            $this->defense += 2;
            $this->health = $this->maxHealth;
            $leveledUp = true;
        }
        return $leveledUp;
    }

    public function takeDamage(int $damage): int {

        // used max function to prevent returning negative numbers so either 0 OR $damage - $this->defense
        $actualDamage = max(0, $damage - $this->defense);
        $this->health = max(0, $this->health - $actualDamage);

        return $actualDamage;
    }

    public function addItem(Item $item): void
    {
        $this->inventory[] = $item;
    }

    public function getInventory(): array
    {
        return $this->inventory;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getHealth(): int
    {
        return $this->health;
    }

    public function getMaxHealth(): int
    {
        return $this->maxHealth;
    }

    public function getAttack(): int
    {
        return $this->attack;
    }

    public function getDefense(): int
    {
        return $this->defense;
    }

    public function getLevel(): int
    {
        return $this->level;
    }

    public function getAcquiredExp(): int
    {
        return $this->acquiredExp;
    }

    public function getNextLevelExp(): int
    {
        return $this->nextLevelExpReq;
    }

    public function isAlive(): bool
    {
        return $this->health > 0;
    }

    public function addExperience(int $exp): void
    {
        $this->acquiredExp += $exp;
    }

    public function heal(int $amount): int
    {
        $oldHealth = $this->health;
        $this->health = min($this->maxHealth, $this->health + $amount);
        return $this->health - $oldHealth; // Actual heal amount
    }

}
