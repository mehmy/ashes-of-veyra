<?php

namespace Tests\Unit;

use App\Entities\Monster;
use PHPUnit\Framework\TestCase;

class MonsterTest extends TestCase
{
    private Monster $monster;

    protected function setUp(): void
    {
        // Create a fresh monster before each test
        $this->monster = new Monster(
            name: 'Test Goblin',
            health: 50,
            maxHealth: 50,
            attack: 10,
            defense: 5,
            expReward: 25
        );
    }

    public function test_monster_can_be_created(): void
    {
        $this->assertInstanceOf(Monster::class, $this->monster);
        $this->assertEquals('Test Goblin', $this->monster->getName());
        $this->assertEquals(50, $this->monster->getHealth());
    }

    public function test_monster_takes_damage_correctly(): void
    {
        $damage = 20;
        $actualDamage = $this->monster->takeDamage($damage);

        // Expected: 20 damage - 5 defense = 15 actual damage
        $this->assertEquals(15, $actualDamage);
        $this->assertEquals(35, $this->monster->getHealth()); // 50 - 15 = 35
    }

    public function test_monster_defense_can_block_all_damage(): void
    {
        $weakDamage = 3; // Less than defense (5)
        $actualDamage = $this->monster->takeDamage($weakDamage);

        $this->assertEquals(0, $actualDamage);
        $this->assertEquals(50, $this->monster->getHealth()); // No damage taken
    }

    public function test_monster_health_cannot_go_negative(): void
    {
        $massiveDamage = 1000;
        $this->monster->takeDamage($massiveDamage);

        $this->assertEquals(0, $this->monster->getHealth());
        $this->assertFalse($this->monster->isAlive());
    }

    public function test_monster_is_alive_when_health_above_zero(): void
    {
        $this->assertTrue($this->monster->isAlive());

        $this->monster->takeDamage(30); // Take some damage
        $this->assertTrue($this->monster->isAlive()); // Still alive

        $this->monster->takeDamage(100); // Kill it
        $this->assertFalse($this->monster->isAlive()); // Now dead
    }

    public function test_monster_returns_correct_attack_power(): void
    {
        $this->assertEquals(10, $this->monster->getAttack());
    }

    public function test_monster_returns_correct_experience_reward(): void
    {
        $this->assertEquals(25, $this->monster->getExpReward());
    }
}