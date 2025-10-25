<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\GameEngine;

// Start game
$game = new GameEngine();

// Display intro
$game->clearScreen();
$game->displayHeader();

echo "\n" . "Eeuwen geleden doofde de Eerste Vlam van Veyra...\n";
echo "Nu ontwaakt je in de duisternis, met één doel:\n";
echo "Vind Balthazar en herstel de vlam.\n";

echo "\n" . "Druk op ENTER om te beginnen...";
fgets(STDIN);

// Main game loop
while (!$game->isGameOver()) {
    $game->clearScreen();
    $game->displayHeader();
    $game->displayRoom();
    $game->displayStatus();

    // Display any messages from previous action
    if (count($game->getMessages()) > 0) {
        echo "\n";
        foreach ($game->getMessages() as $message) {
            echo $message . "\n";
        }
        $game->clearMessages();
    }

    echo "\n💬 Wat wil je doen? (type 'help' voor opties): ";
    $input = trim(fgets(STDIN));
    $input = strtolower($input);

    // Process command
    switch ($input) {
        case 'north':
        case 'south':
        case 'east':
        case 'west':
            $game->move($input);
            break;

        case 'attack':
        case 'a':
            $game->attack();
            break;

        case 'loot':
        case 'l':
            $game->lootTreasure();
            break;

        case 'status':
        case 's':
        case 'look':
            // Just refresh the display
            break;

        case 'help':
        case 'h':
            $game->displayHelp();
            echo "\nDruk op ENTER om verder te gaan...";
            fgets(STDIN);
            break;

        case 'quit':
        case 'q':
            echo "\n👋 Tot ziens!\n";
            exit;

        default:
            echo "\n❌ Onbekend commando. Type 'help' voor opties.\n";
            echo "Druk op ENTER om verder te gaan...";
            fgets(STDIN);
            break;
    }
}

// Game over screen
$game->displayGameOver();