<?php

namespace App\Services;

use App\Builders\DungeonBuilder;
use App\Entities\Player;
use App\Entities\Room;
use App\Factories\MonsterFactory;

class GameEngine
{
    private Player $player;
    private Room $currentRoom;
    private array $messages = [];
    private bool $gameOver = false;
    private bool $won = false;

    public function __construct()
    {
        $this->player = new Player(
            name: "Tarnished",
            health: 100,
            maxHealth: 100,
            attack: 10,
            defense: 5,
            level: 1,
            acquiredExp: 0,
            nextLevelExpReq: 100,
            inventory: []
        );

        $monsterFactory = new MonsterFactory();
        $dungeonBuilder = new DungeonBuilder($monsterFactory);

        $this->currentRoom = $dungeonBuilder->build();
        $this->currentRoom->markVisited();


        $this->addMessage("=== DUNGEON CRAWLER: Ashes of Veyra ===");
        $this->addMessage("Je ontwaakt in de duisternis...");

    }

    public function getPlayer(): Player
    {
        return $this->player;
    }

    public function getCurrentRoom(): Room
    {
        return $this->currentRoom;
    }

    public function getMessages(): array
    {
        return $this->messages;
    }

    public function clearMessages(): void
    {
        $this->messages = [];
    }

    public function isGameOver(): bool
    {
        return $this->gameOver;
    }

    public function hasWon(): bool
    {
        return $this->won;
    }

    private function addMessage(string $message): void
    {
        $this->messages[] = $message;
    }

    public function move(string $direction): bool
    {
        if ($this->currentRoom->hasMonster()) {
            $this->addMessage("Je kunt niet bewegen terwijl er een monster in de kamer is!");
            return false;
        }

        // Check if exit exists
        $nextRoom = $this->currentRoom->getExit($direction);

        if ($nextRoom === null) {
            $this->addMessage("Je kunt niet naar {$direction} gaan.");
            return false;
        }

        $this->currentRoom = $nextRoom;
        $this->currentRoom->markVisited();
        $this->addMessage("Je loopt naar het {$direction}.");

        // Check if this is the final boss room and boss is dead
        if ($this->currentRoom->getName() === "Kamer van de Vlam" && !$this->currentRoom->hasMonster()) {
            $this->won = true;
            $this->gameOver = true;
            $this->addMessage("");
            $this->addMessage("=== OVERWINNING! ===");
            $this->addMessage("Je hebt de Corrupted Wachter verslagen en de Eerste Vlam hersteld!");
            $this->addMessage("Veyra is gered! Het licht keert terug!");
        }

        return true;

    }

    public function attack(): bool
    {
        if (!$this->currentRoom->hasMonster()) {
            $this->addMessage("Er is geen monster om aan te vallen!");
            return false;
        }

        $monster = $this->currentRoom->getMonster();

        // Player attacks monster
        $damageDealt = $monster->takeDamage($this->player->getAttack());
        $this->addMessage("Je valt {$monster->getName()} aan voor {$damageDealt} schade!");

        // Check if monster died
        if (!$monster->isAlive()) {
            $exp = $monster->getExpReward();
            $this->addMessage("{$monster->getName()} is verslagen! Je krijgt {$exp} ervaring.");

            $this->player->addExperience($exp);

            if ($this->player->nextLevel()) {
                $this->addMessage("");
                $this->addMessage("*** LEVEL UP! Je bent nu level {$this->player->getLevel()}! ***");
                $this->addMessage("Max HP: {$this->player->getMaxHealth()} | ATK: {$this->player->getAttack()} | DEF: {$this->player->getDefense()}");
            }

            return true;
        }

        // Monster attacks back
        $damageReceived = $this->player->takeDamage($monster->getAttack());
        $this->addMessage("{$monster->getName()} valt terug aan voor {$damageReceived} schade!");

        // Check if player died
        if (!$this->player->isAlive()) {
            $this->gameOver = true;
            $this->addMessage("");
            $this->addMessage("=== GAME OVER ===");
            $this->addMessage("Je bent verslagen door {$monster->getName()}...");
            $this->addMessage("De duisternis neemt je over.");
        }

        return true;
    }

    public function lootTreasure(): bool
    {
        if (!$this->currentRoom->hasTreasure()) {
            $this->addMessage("Er is geen schat in deze kamer.");
            return false;
        }

        $treasure = $this->currentRoom->getTreasure();

        if ($treasure === "healing_potion") {
            $healAmount = 50;
            $actualHeal = $this->player->heal($healAmount);
            $this->addMessage("Je vindt een healing potion en herstelt {$actualHeal} HP!");
        }

        return true;
    }

    public function getAvailableActions(): array
    {
        $actions = [];

        // Movement actions
        foreach ($this->currentRoom->getExits() as $direction) {
            $actions[] = $direction;
        }

        // Combat actions
        if ($this->currentRoom->hasMonster()) {
            $actions[] = 'attack';
        }

        // Loot actions
        if ($this->currentRoom->hasTreasure()) {
            $actions[] = 'loot';
        }

        // Always available
        $actions[] = 'status';
        $actions[] = 'look';
        $actions[] = 'quit';

        return $actions;
    }

    public function displayRoom(): void
    {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "📍 " . $this->currentRoom->getName() . "\n";
        echo str_repeat("=", 60) . "\n";
        echo $this->currentRoom->getDescription() . "\n\n";

        if ($this->currentRoom->hasMonster()) {
            $monster = $this->currentRoom->getMonster();
            echo "⚔️  {$monster->getName()} (HP: {$monster->getHealth()}/{$monster->getMaxHealth()})\n";
        }

        if ($this->currentRoom->hasTreasure()) {
            echo "💰 Je ziet iets glinsterend in de hoek...\n";
        }

        echo "\n🚪 Uitgangen: " . implode(", ", $this->currentRoom->getExits()) . "\n";
    }

    public function displayStatus(): void
    {
        echo "\n" . str_repeat("-", 60) . "\n";
        echo "👤 {$this->player->getName()} | Level {$this->player->getLevel()}\n";
        echo "❤️  HP: {$this->player->getHealth()}/{$this->player->getMaxHealth()}\n";
        echo "⚔️  ATK: {$this->player->getAttack()} | 🛡️  DEF: {$this->player->getDefense()}\n";
        echo "⭐ EXP: {$this->player->getAcquiredExp()}/{$this->player->getNextLevelExp()}\n";
        echo str_repeat("-", 60) . "\n";
    }

}
