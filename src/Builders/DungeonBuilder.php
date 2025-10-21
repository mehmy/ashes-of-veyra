<?php

namespace App\Builders;

use App\Entities\Item;
use App\Entities\Room;
use App\Factories\MonsterFactory;

class DungeonBuilder
{
    public function __construct(
        private MonsterFactory $monsterFactory,
    ) {}

    public function build(): Room
    {
        $start = new Room(
            name: "Ontwaken",
            description: "Je wordt wakker in een donkere cel. Een roestig zwaard ligt naast je. Je lamp flakkert zwak."
        );

        $room1B = new Room(
            name: "Oude Crypte",
            description: "Een stoffige crypte met gebroken sarcofagen. Je hoort gefluister in het duister.",
            monster: $this->monsterFactory->create('goblin')
        );

        $room2 = new Room(
            name: "Doorgang",
            description: "Een smalle gang met verweerde muurschilderingen van een vlam.",
            monster: $this->monsterFactory->create('goblin')
        );

        $room3 = new Room(
            name: "Hal van Echo's",
            description: "Een grote hal waar elk geluid weergalmt. Voetstappen naderen...",
            monster: $this->monsterFactory->create('orc')
        );

        $room3B = new Room(
            name: "Vergeten Kapel",
            description: "Een kleine kapel met een altaar. Op het altaar ligt een fles met gloeiende vloeistof.",
            treasure: "healing_potion"
        );

        $room5 = new Room(
            name: "Schatkamer",
            description: "Een kamer gevuld met oude relikwieën. Tussen het stof vind je een helingsdrank.",
            treasure: "healing_potion"
        );

        $miniBoss = new Room(
            name: "Wachtersportaal",
            description: "Een imposante deur met runen. Een gecorrumpeerde ridder staat voor de doorgang.",
            monster: $this->monsterFactory->create('corrupted_knight')
        );

        $room6B = new Room(
            name: "Bibliotheek",
            description: "Een verwoeste bibliotheek. Tussen de boeken schuilt een vijand.",
            monster: $this->monsterFactory->create('orc')
        );

        $finalBoss = new Room(
            name: "Kamer van de Vlam",
            description: "De legendarische kamer waar ooit de Eerste Vlam brandde. Nu staat daar de gevallen engel Balthazar, verteerd door corruptie.",
            monster: $this->monsterFactory->create('balthazar')
        );

        // Connect rooms (build the map)
        // Start connections
        $start->setExit('east', $room2);
        $start->setExit('south', $room1B);

        // Room 1B (dead end)
        $room1B->setExit('north', $start);

        // Room 2 connections
        $room2->setExit('west', $start);
        $room2->setExit('north', $room3);

        // Room 3 connections
        $room3->setExit('south', $room2);
        $room3->setExit('east', $room3B);
        $room3->setExit('west', $room5);
        $room3->setExit('north', $miniBoss);

        // Room 3B (dead end - treasure)
        $room3B->setExit('west', $room3);

        // Room 5 (dead end - treasure)
        $room5->setExit('east', $room3);

        // Mini-boss connections
        $miniBoss->setExit('south', $room3);
        $miniBoss->setExit('east', $room6B);
        $miniBoss->setExit('north', $finalBoss);

        // Room 6B
        $room6B->setExit('west', $miniBoss);

        // Final boss
        $finalBoss->setExit('south', $miniBoss);

        return $start;
    }

}