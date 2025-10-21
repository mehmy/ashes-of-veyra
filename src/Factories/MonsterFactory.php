<?php

namespace Myc\AshesOfVeyra\Factories;

use Myc\AshesOfVeyra\Entities\Monster;

class MonsterFactory
{
    // Factory Pattern to easily create new monsters in game
    public function create(string $type): Monster
    {
        return match ($type) {
            "goblin" => new Monster(
                name: "Goblin",
                health: 30,
                maxHealth: 30,
                attackPower: 5,
                defense: 2,
                expReward: 10,
            ),
            'orc' => new Monster(
                name: "Orc",
                health: 60,
                maxHealth: 60,
                attackPower: 12,
                defense: 5,
                expReward: 25,
            ),
            'troll' => new Monster(
                name: "Troll",
                health: 100,
                maxHealth: 100,
                attackPower: 20,
                defense: 15,
                expReward: 50,
            ),
            default => throw new \InvalidArgumentException("Unknown type \"{$type}\""),
        };
    }
}