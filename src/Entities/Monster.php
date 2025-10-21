<?php

namespace Myc\AshesOfVeyra\Entities;

class Monster
{
    public function __construct(
        private string $name,
        private int $health,
        private int $maxHealth,
        private int $attackPower,
        private int $defense,
        private int $expReward
    ) {}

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

    public function isAlive(): bool{
        // If Health of player is higher than 0 than return true
        return $this->health > 0;
    }

    public function takeDamage(int $damage): int {

        // used max function to prevent returning negative numbers so either 0 OR $damage - $this->defense
        $actualDamage = max(0, $this->health - $damage);
        $this->health = max(0, $this->health - $actualDamage);

        return $actualDamage;
    }

    public function getAttackPower(): int
    {
        return $this->attackPower;
    }

    public function getDefense(): int
    {
        return $this->defense;
    }

    public function getExpReward(): int
    {
        return $this->expReward;
    }


}