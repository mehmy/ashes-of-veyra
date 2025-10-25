<?php

namespace Tests\Unit;

use App\Entities\Room;
use App\Entities\Monster;
use PHPUnit\Framework\TestCase;

class RoomTest extends TestCase
{
    public function test_room_can_be_created(): void
    {
        $room = new Room(
            name: 'Test Room',
            description: 'A test room'
        );

        $this->assertInstanceOf(Room::class, $room);
        $this->assertEquals('Test Room', $room->getName());
        $this->assertEquals('A test room', $room->getDescription());
    }

    public function test_room_can_have_monster(): void
    {
        $monster = new Monster('Goblin', 30, 30, 5, 2, 10);
        $room = new Room(
            name: 'Monster Room',
            description: 'A dangerous room',
            monster: $monster
        );

        $this->assertTrue($room->hasMonster());
        $this->assertSame($monster, $room->getMonster());
    }

    public function test_room_without_monster_returns_false(): void
    {
        $room = new Room(
            name: 'Empty Room',
            description: 'Nothing here'
        );

        $this->assertFalse($room->hasMonster());
        $this->assertNull($room->getMonster());
    }

    public function test_room_has_no_monster_when_monster_is_dead(): void
    {
        $monster = new Monster('Goblin', 30, 30, 5, 2, 10);
        $room = new Room(
            name: 'Monster Room',
            description: 'A dangerous room',
            monster: $monster
        );

        // Kill the monster
        $monster->takeDamage(1000);

        $this->assertFalse($room->hasMonster()); // Should return false
        $this->assertNotNull($room->getMonster()); // Monster object still exists
    }

    public function test_room_can_have_treasure(): void
    {
        $room = new Room(
            name: 'Treasure Room',
            description: 'A room with treasure',
            treasure: 'healing_potion'
        );

        $this->assertTrue($room->hasTreasure());
        $this->assertEquals('healing_potion', $room->getTreasure());
    }

    public function test_treasure_can_only_be_looted_once(): void
    {
        $room = new Room(
            name: 'Treasure Room',
            description: 'A room with treasure',
            treasure: 'healing_potion'
        );

        // First loot
        $treasure = $room->getTreasure();
        $this->assertEquals('healing_potion', $treasure);

        // Second loot - should be null
        $this->assertFalse($room->hasTreasure());
        $this->assertNull($room->getTreasure());
    }

    public function test_room_can_connect_to_other_rooms(): void
    {
        $room1 = new Room('Room 1', 'First room');
        $room2 = new Room('Room 2', 'Second room');

        $room1->setExit('north', $room2);

        $this->assertEquals(['north'], $room1->getExits());
        $this->assertSame($room2, $room1->getExit('north'));
    }

    public function test_room_returns_null_for_non_existent_exit(): void
    {
        $room = new Room('Room 1', 'First room');

        $this->assertNull($room->getExit('north'));
    }

    public function test_room_can_have_multiple_exits(): void
    {
        $room1 = new Room('Center', 'Center room');
        $room2 = new Room('North', 'North room');
        $room3 = new Room('South', 'South room');

        $room1->setExit('north', $room2);
        $room1->setExit('south', $room3);

        $exits = $room1->getExits();
        $this->assertCount(2, $exits);
        $this->assertContains('north', $exits);
        $this->assertContains('south', $exits);
    }

    public function test_room_can_be_marked_as_visited(): void
    {
        $room = new Room('Test Room', 'A test room');

        $this->assertFalse($room->isVisited());

        $room->markVisited();
        $this->assertTrue($room->isVisited());
    }
}