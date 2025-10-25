<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\GameEngine;

// Start game
$game = new GameEngine();

// Display intro messages
foreach ($game->getMessages() as $message) {
    echo $message . "\n";
}
$game->clearMessages();

// Main game loop
while (!$game->isGameOver()) {
    $game->displayRoom();
    $game->displayStatus();

    echo "\n💬 Wat wil je doen? (type 'help' voor opties): ";
    $input = trim(fgets(STDIN));
    $input = strtolower($input);

    $game->clearMessages();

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
            // Status already shown
            break;

        case 'look':
            // Room already shown
            break;

        case 'help':
        case 'h':
            echo "\n📋 Beschikbare commando's:\n";
            echo "  north/south/east/west - Beweeg in een richting\n";
            echo "  attack (a)            - Val monster aan\n";
            echo "  loot (l)              - Pak schat\n";
            echo "  status (s)            - Bekijk stats\n";
            echo "  look                  - Bekijk kamer opnieuw\n";
            echo "  help (h)              - Toon dit menu\n";
            echo "  quit (q)              - Stop spel\n";
            break;

        case 'quit':
        case 'q':
            echo "\n👋 Tot ziens!\n";
            exit;

        default:
            $game->getMessages()[] = "Onbekend commando. Type 'help' voor opties.";
            break;
    }

    // Display messages
    if (count($game->getMessages()) > 0) {
        echo "\n";
        foreach ($game->getMessages() as $message) {
            echo $message . "\n";
        }
    }
}

// Game over screen
echo "\n";
if ($game->hasWon()) {
    echo "🎉 Gefeliciteerd! Je hebt het spel uitgespeeld!\n";
} else {
    echo "💀 Helaas, je bent verslagen...\n";
}