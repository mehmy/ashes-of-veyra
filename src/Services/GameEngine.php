<?php

namespace App\Services;

use App\Entities\Player;
use App\Entities\Room;
use App\Builders\DungeonBuilder;
use App\Factories\MonsterFactory;

class GameEngine
{
    private Player $player;
    private Room $currentRoom;
    private array $messages = [];
    private bool $gameOver = false;
    private bool $won = false;

    // ANSI Color codes
    private const COLOR_RESET = "\033[0m";
    private const COLOR_RED = "\033[31m";
    private const COLOR_GREEN = "\033[32m";
    private const COLOR_YELLOW = "\033[33m";
    private const COLOR_BLUE = "\033[34m";
    private const COLOR_MAGENTA = "\033[35m";
    private const COLOR_CYAN = "\033[36m";
    private const COLOR_WHITE = "\033[37m";
    private const COLOR_BOLD = "\033[1m";
    private const COLOR_DIM = "\033[2m";

    public function __construct()
    {
        $this->player = new Player(
            name: "Tarnished",
            health: 100,
            maxHealth: 100,
            attack: 13,
            defense: 5,
            level: 1,
            acquiredExp: 0,
            nextLevelExpReq: 30,
            inventory: []
        );

        $monsterFactory = new MonsterFactory();
        $dungeonBuilder = new DungeonBuilder($monsterFactory);
        $this->currentRoom = $dungeonBuilder->build();
        $this->currentRoom->markVisited();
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

    private function addMessage(string $message, string $type = 'info'): void
    {
        $prefix = match($type) {
            'success' => self::COLOR_GREEN . '✓ ',
            'error' => self::COLOR_RED . '✗ ',
            'warning' => self::COLOR_YELLOW . '⚠ ',
            'combat' => self::COLOR_RED . '⚔️  ',
            'levelup' => self::COLOR_MAGENTA . '⭐ ',
            'treasure' => self::COLOR_YELLOW . '💰 ',
            default => self::COLOR_CYAN . 'ℹ️  '
        };

        $this->messages[] = $prefix . $message . self::COLOR_RESET;
    }

    public function isGameOver(): bool
    {
        return $this->gameOver;
    }

    public function hasWon(): bool
    {
        return $this->won;
    }

    public function move(string $direction): bool
    {
        if ($this->currentRoom->hasMonster()) {
            $this->addMessage("Je kunt niet bewegen terwijl er een monster in de kamer is!", 'error');
            return false;
        }

        $nextRoom = $this->currentRoom->getExit($direction);

        if ($nextRoom === null) {
            $this->addMessage("Je kunt niet naar {$direction} gaan.", 'error');
            return false;
        }

        $this->currentRoom = $nextRoom;
        $this->currentRoom->markVisited();
        $this->addMessage("Je loopt naar het {$direction}.", 'success');

        // Check if this is the final boss room and boss is dead = WIN
        if ($this->currentRoom->getName() === "Kamer van de Vlam" && !$this->currentRoom->hasMonster()) {
            $this->won = true;
            $this->gameOver = true;
        }

        return true;
    }

    public function attack(): bool
    {
        if (!$this->currentRoom->hasMonster()) {
            $this->addMessage("Er is geen monster om aan te vallen!", 'error');
            return false;
        }

        $monster = $this->currentRoom->getMonster();

        // Player attacks monster
        $damageDealt = $monster->takeDamage($this->player->getAttack());
        $this->addMessage("Je valt {$monster->getName()} aan voor {$damageDealt} schade!", 'combat');

        // Check if monster died
        if (!$monster->isAlive()) {
            $exp = $monster->getExpReward();
            $this->addMessage("{$monster->getName()} is verslagen! +{$exp} EXP", 'success');

            $this->player->addExperience($exp);

            if ($this->player->nextLevel()) {
                $this->addMessage("", 'info');
                $this->addMessage("LEVEL UP! Je bent nu level {$this->player->getLevel()}!", 'levelup');
                $this->addMessage("Stats: HP {$this->player->getMaxHealth()} | ATK {$this->player->getAttack()} | DEF {$this->player->getDefense()}", 'levelup');
            }

            if ($monster->getName() === "Balthazar, de Gevallen Engel") {
                $this->won = true;
                $this->gameOver = true;
            }

            return true;
        }

        // Monster attacks back
        $damageReceived = $this->player->takeDamage($monster->getAttack());
        $this->addMessage("{$monster->getName()} valt terug aan voor {$damageReceived} schade!", 'combat');

        // Check if player died
        if (!$this->player->isAlive()) {
            $this->gameOver = true;
        }

        return true;
    }

    public function lootTreasure(): bool
    {
        if (!$this->currentRoom->hasTreasure()) {
            $this->addMessage("Er is geen schat in deze kamer.", 'error');
            return false;
        }

        $treasure = $this->currentRoom->getTreasure();

        if ($treasure === "healing_potion") {
            $healAmount = 50;
            $actualHeal = $this->player->heal($healAmount);
            $this->addMessage("Je vindt een healing potion en herstelt {$actualHeal} HP!", 'treasure');
        }

        return true;
    }

    /**
     * Clear the terminal screen
     */
    public function clearScreen(): void
    {
        // Works on Unix/Linux/Mac and Windows
        echo "\033[2J\033[;H";
    }

    /**
     * Display a fancy header
     */
    public function displayHeader(): void
    {
        echo self::COLOR_BOLD . self::COLOR_CYAN;
        echo "\n";
        echo "╔════════════════════════════════════════════════════════════════════╗\n";
        echo "║                  DUNGEON CRAWLER: De Val van de Fakkel            ║\n";
        echo "╚════════════════════════════════════════════════════════════════════╝\n";
        echo self::COLOR_RESET;
    }

    /**
     * Display current room with fancy formatting
     */
    public function displayRoom(): void
    {
        echo "\n" . self::COLOR_BOLD . self::COLOR_YELLOW;
        echo "┌─────────────────────────────────────────────────────────────────┐\n";
        echo "│ 📍 " . str_pad($this->currentRoom->getName(), 60) . "│\n";
        echo "└─────────────────────────────────────────────────────────────────┘\n";
        echo self::COLOR_RESET;

        echo self::COLOR_DIM . $this->currentRoom->getDescription() . self::COLOR_RESET . "\n";

        // Monster info
        if ($this->currentRoom->hasMonster()) {
            $monster = $this->currentRoom->getMonster();
            echo "\n" . self::COLOR_RED . self::COLOR_BOLD;
            echo "⚔️  {$monster->getName()}\n";
            echo self::COLOR_RESET;
            echo $this->createHealthBar($monster->getHealth(), $monster->getMaxHealth(), 'monster') . "\n";
        }

        // Treasure info
        if ($this->currentRoom->hasTreasure()) {
            echo "\n" . self::COLOR_YELLOW . "💰 Je ziet iets glinsterend in de hoek..." . self::COLOR_RESET . "\n";
        }

        // Exits
        echo "\n" . self::COLOR_CYAN . "🚪 Uitgangen: " . self::COLOR_WHITE;
        echo implode(self::COLOR_DIM . " | " . self::COLOR_WHITE, $this->currentRoom->getExits());
        echo self::COLOR_RESET . "\n";
    }

    /**
     * Display player status with fancy formatting
     */
    public function displayStatus(): void
    {
        echo "\n" . self::COLOR_BOLD . self::COLOR_GREEN;
        echo "┌─────────────────────────────────────────────────────────────────┐\n";
        echo "│ 👤 {$this->player->getName()} | Level {$this->player->getLevel()}";
        echo str_repeat(" ", 60 - strlen($this->player->getName()) - strlen((string)$this->player->getLevel()) - 13) . "│\n";
        echo "└─────────────────────────────────────────────────────────────────┘\n";
        echo self::COLOR_RESET;

        // Health bar
        echo self::COLOR_GREEN . "❤️  HP: " . self::COLOR_RESET;
        echo $this->createHealthBar($this->player->getHealth(), $this->player->getMaxHealth(), 'player') . "\n";

        // Stats
        echo self::COLOR_CYAN . "⚔️  ATK: " . self::COLOR_WHITE . $this->player->getAttack() . self::COLOR_RESET;
        echo self::COLOR_DIM . " | " . self::COLOR_RESET;
        echo self::COLOR_CYAN . "🛡️  DEF: " . self::COLOR_WHITE . $this->player->getDefense() . self::COLOR_RESET;
        echo self::COLOR_DIM . " | " . self::COLOR_RESET;
        echo self::COLOR_MAGENTA . "⭐ EXP: " . self::COLOR_WHITE;
        echo "{$this->player->getAcquiredExp()}/{$this->player->getNextLevelExp()}" . self::COLOR_RESET . "\n";
    }

    /**
     * Create a visual health bar
     */
    private function createHealthBar(int $current, int $max, string $type = 'player'): string
    {
        $percentage = ($current / $max) * 100;
        $barLength = 30;
        $filledLength = (int) round(($percentage / 100) * $barLength);

        // Color based on health percentage
        if ($percentage > 66) {
            $color = self::COLOR_GREEN;
        } elseif ($percentage > 33) {
            $color = self::COLOR_YELLOW;
        } else {
            $color = self::COLOR_RED;
        }

        $bar = $color . str_repeat("█", $filledLength) . self::COLOR_DIM . str_repeat("░", $barLength - $filledLength) . self::COLOR_RESET;

        return $bar . " " . self::COLOR_WHITE . "{$current}/{$max}" . self::COLOR_RESET;
    }

    /**
     * Display game over screen
     */
    public function displayGameOver(): void
    {
        $this->clearScreen();

        if ($this->won) {
            echo self::COLOR_BOLD . self::COLOR_GREEN;
            echo "\n";
            echo "╔════════════════════════════════════════════════════════════════════╗\n";
            echo "║                           🎉 OVERWINNING! 🎉                       ║\n";
            echo "╚════════════════════════════════════════════════════════════════════╝\n";
            echo self::COLOR_RESET . "\n";
            echo self::COLOR_YELLOW . "Je hebt Balthazar de Gevallen Engel verslagen!\n";
            echo "De Eerste Vlam brandt opnieuw.\n";
            echo "Veyra is gered! Het licht keert terug naar de wereld.\n" . self::COLOR_RESET;
        } else {
            echo self::COLOR_BOLD . self::COLOR_RED;
            echo "\n";
            echo "╔════════════════════════════════════════════════════════════════════╗\n";
            echo "║                          💀 GAME OVER 💀                           ║\n";
            echo "╚════════════════════════════════════════════════════════════════════╝\n";
            echo self::COLOR_RESET . "\n";
            echo self::COLOR_DIM . "Je bent verslagen in de duisternis van Veyra...\n";
            echo "De vlam blijft gedoofd. De wereld vergeet.\n" . self::COLOR_RESET;
        }

        echo "\n";
    }

    /**
     * Display available commands
     */
    public function displayHelp(): void
    {
        echo "\n" . self::COLOR_BOLD . self::COLOR_CYAN . "📋 Beschikbare Commando's:" . self::COLOR_RESET . "\n";
        echo self::COLOR_YELLOW . "  Beweging:   " . self::COLOR_WHITE . "north, south, east, west" . self::COLOR_RESET . "\n";
        echo self::COLOR_RED . "  Combat:     " . self::COLOR_WHITE . "attack (a)" . self::COLOR_RESET . "\n";
        echo self::COLOR_YELLOW . "  Interactie: " . self::COLOR_WHITE . "loot (l)" . self::COLOR_RESET . "\n";
        echo self::COLOR_GREEN . "  Info:       " . self::COLOR_WHITE . "status (s), look, help (h)" . self::COLOR_RESET . "\n";
        echo self::COLOR_DIM . "  Andere:     " . self::COLOR_WHITE . "quit (q)" . self::COLOR_RESET . "\n";
    }
}