<?php

namespace Tests\Unit;

use App\Entities\Player;
use PHPUnit\Framework\TestCase;

class PlayerTest extends TestCase
{
    private Player $player;

    protected function setUp(): void
    {
        $this->player = new Player(
            name: 'Test Hero',
            health: 100,
            maxHealth: 100,
            attack: 15,
            defense: 10,
            level: 1,
            acquiredExp: 0,
            nextLevelExpReq: 100,
            inventory: []
        );
    }

    public function test_player_can_be_created(): void
    {
        $this->assertInstanceOf(Player::class, $this->player);
        $this->assertEquals('Test Hero', $this->player->getName());
        $this->assertEquals(100, $this->player->getHealth());
    }

    public function test_player_takes_damage_correctly(): void
    {
        $damage = 25;
        $actualDamage = $this->player->takeDamage($damage);

        // Expected: 25 - 10 defense = 15 actual damage
        $this->assertEquals(15, $actualDamage);
        $this->assertEquals(85, $this->player->getHealth());
    }

    public function test_player_can_heal(): void
    {
        // Damage player first
        $this->player->takeDamage(50);
        $this->assertEquals(60, $this->player->getHealth());

        // Heal
        $actualHeal = $this->player->heal(30);
        $this->assertEquals(30, $actualHeal);
        $this->assertEquals(90, $this->player->getHealth());
    }

    public function test_player_cannot_heal_above_max_health(): void
    {
        // Player at full health
        $actualHeal = $this->player->heal(50);

        $this->assertEquals(0, $actualHeal); // No healing happened
        $this->assertEquals(100, $this->player->getHealth()); // Still at max
    }

    public function test_player_can_gain_experience(): void
    {
        $this->assertEquals(0, $this->player->getAcquiredExp());

        $this->player->addExperience(50);
        $this->assertEquals(50, $this->player->getAcquiredExp());
    }

    public function test_player_levels_up_when_enough_experience(): void
    {
        $this->assertEquals(1, $this->player->getLevel());

        // Add enough exp to level up
        $this->player->addExperience(100);
        $didLevelUp = $this->player->nextLevel();

        $this->assertTrue($didLevelUp);
        $this->assertEquals(2, $this->player->getLevel());
        $this->assertEquals(0, $this->player->getAcquiredExp()); // Exp reset
    }

    public function test_player_keeps_remainder_exp_after_level_up(): void
    {
        // Add 150 exp (needs 100 to level up)
        $this->player->addExperience(150);
        $this->player->nextLevel();

        $this->assertEquals(2, $this->player->getLevel());
        $this->assertEquals(50, $this->player->getAcquiredExp()); // Remainder
    }

    public function test_player_can_level_up_multiple_times(): void
    {
        // Give massive exp
        $this->player->addExperience(500);
        $this->player->nextLevel();

        // Should be level 3+ (100 for lvl 2, 200 for lvl 3, etc.)
        $this->assertGreaterThan(2, $this->player->getLevel());
    }

    public function test_player_stats_increase_on_level_up(): void
    {
        $initialMaxHealth = $this->player->getMaxHealth();
        $initialAttack = $this->player->getAttack();
        $initialDefense = $this->player->getDefense();

        // Level up
        $this->player->addExperience(100);
        $this->player->nextLevel();

        // Stats should have increased
        $this->assertEquals($initialMaxHealth + 10, $this->player->getMaxHealth());
        $this->assertEquals($initialAttack + 2, $this->player->getAttack());
        $this->assertEquals($initialDefense + 2, $this->player->getDefense());
    }

    public function test_player_is_fully_healed_on_level_up(): void
    {
        // Damage player
        $this->player->takeDamage(50);
        $this->assertLessThan(100, $this->player->getHealth());

        // Level up
        $this->player->addExperience(100);
        $this->player->nextLevel();

        // Should be at max health
        $this->assertEquals($this->player->getMaxHealth(), $this->player->getHealth());
    }

    public function test_player_is_alive_when_health_above_zero(): void
    {
        $this->assertTrue($this->player->isAlive());

        $this->player->takeDamage(50);
        $this->assertTrue($this->player->isAlive());

        $this->player->takeDamage(100);
        $this->assertFalse($this->player->isAlive());
    }
}