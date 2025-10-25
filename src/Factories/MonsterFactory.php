<?php

namespace App\Factories;

use App\Entities\Monster;

class MonsterFactory
{
    public function create(string $type): Monster
    {
        return match($type) {
            // Early game - Levels 1-2
            'goblin' => new Monster(
                name: 'Goblin Scavenger',
                health: 35,
                maxHealth: 35,
                attack: 8,
                defense: 2,
                expReward: 30
            ),

            // Midgame - Level 2-3
            'orc' => new Monster(
                name: 'Orc Berserker',
                health: 70,
                maxHealth: 70,
                attack: 15,
                defense: 6,
                expReward: 50
            ),

            // Mini-boss - Level 3
            'corrupted_knight' => new Monster(
                name: 'Corrupted Knight',
                health: 90,
                maxHealth: 90,
                attack: 18,
                defense: 7,
                expReward: 80
            ),

            // Final boss - Level 4+
            'balthazar' => new Monster(
                name: 'Balthazar, de Gevallen Engel',
                health: 140,
                maxHealth: 140,
                attack: 20,
                defense: 10,
                expReward: 150
            ),

            // Optional: Extra enemy type voor variatie
            'shadow_fiend' => new Monster(
                name: 'Shadow Fiend',
                health: 50,
                maxHealth: 50,
                attack: 12,
                defense: 3,
                expReward: 40
            ),

            default => throw new \InvalidArgumentException("Unknown monster type: {$type}")
        };
    }
}