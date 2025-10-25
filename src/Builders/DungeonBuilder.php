<?php

namespace App\Builders;

use App\Entities\Room;
use App\Factories\MonsterFactory;

class DungeonBuilder
{
    public function __construct(
        private MonsterFactory $monsterFactory
    ) {}

    public function build(): Room
    {
        // ===== FLOOR 1: THE AWAKENING (Level 1) =====

        $start = new Room(
            name: "Cel van Ontwaken",
            description: "Je ligt op koude stenen. Je lamp flakkert zwak. Een roestig zwaard ligt binnen handbereik. In de verte hoor je het druppelen van water en... iets anders."
        );

        $hallway1 = new Room(
            name: "Verlaten Gang",
            description: "Een smalle gang met verweerde muurschilderingen. Je herkent symbolen van een vlam. Een kleine, gedaante sluipt in de schaduw.",
            monster: $this->monsterFactory->create('goblin')
        );

        $oldCrypt = new Room(
            name: "Oude Crypte",
            description: "Gebroken sarcofagen liggen verspreid. Tussen de botten zie je beweging - een goblin doorzoekt de resten.",
            monster: $this->monsterFactory->create('goblin')
        );

        // ===== FLOOR 2: THE CORRUPTION SPREADS (Level 2) =====

        $echoHall = new Room(
            name: "Hal van Echo's",
            description: "Een grote hal waar elk geluid weergalmt. Zuilen liggen omgevallen. Een grotere gedaante - een Orc - staat tussen de ruïnes, mompelend in een vreemde taal.",
            monster: $this->monsterFactory->create('orc')
        );

        $chapel = new Room(
            name: "Vergeten Kapel",
            description: "Een kleine kapel, ooit gewijd aan de Vlam. Het altaar staat nog overeind. Erop ligt een fles met gloeiende, gouden vloeistof - alsof de Vlam zelf hem daar heeft achtergelaten.",
            treasure: "healing_potion"
        );

        $armory = new Room(
            name: "Oude Wapenruimte",
            description: "Roestige wapens hangen aan de muur. In de hoek ligt een intact flesje met helende vloeistof, beschermd door een zwakke schijn van licht.",
            treasure: "healing_potion"
        );

        $shadowChamber = new Room(
            name: "Kamer van Schaduwen",
            description: "De lucht voelt zwaar hier. Schaduwen bewegen onnatuurlijk. Een Shadow Fiend materialiseert uit de duisternis.",
            monster: $this->monsterFactory->create('shadow_fiend')
        );

        // ===== FLOOR 3: THE GUARDIAN'S DOMAIN (Level 3) =====

        $ancientLibrary = new Room(
            name: "Verwoeste Bibliotheek",
            description: "Eeuwenoude boeken liggen verscheurd op de grond. Tussen de as van verbrande kennis zoekt een Orc naar iets... of iemand.",
            monster: $this->monsterFactory->create('orc')
        );

        $guardianGate = new Room(
            name: "Poort van de Wachter",
            description: "Een massieve deur met runen die zwak gloeien. Voor de deur staat een ridder in zwart harnas - ooit een beschermer, nu verteerd door corruptie. Hij draait zich naar je om.",
            monster: $this->monsterFactory->create('corrupted_knight')
        );

        // ===== FLOOR 4: THE FIRST FLAME (Level 4) =====

        $flameApproach = new Room(
            name: "Voorhof van de Vlam",
            description: "De lucht trilt van oude macht. Schorren op de muren vertellen het verhaal van de Val. Voor je ligt de laatste kamer - en je voelt een enorme aanwezigheid."
        );

        $finalBoss = new Room(
            name: "Kamer van de Vlam",
            description: "Een enorme kamer met een uitgedoofde vuurplaats in het midden. Daar, bij de as van de Eerste Vlam, staat een monsterlijke gedaante - de laatste Wachter, volledig verteerd door corruptie. Zijn ogen gloeien rood. 'De vlam... moet blijven... doven...' kreunt hij."
        );

        // Add the actual boss AFTER reaching it through the gate
        $finalBossWithMonster = new Room(
            name: "Kamer van de Vlam",
            description: "De Gevallen Engel Balthazar brult en valt je aan! De grond trilt onder zijn voetstappen. Dit is je laatste gevecht!",
            monster: $this->monsterFactory->create('balthazar')
        );

        // ===== CONNECTING THE DUNGEON =====

        // Floor 1 connections
        $start->setExit('north', $hallway1);
        $start->setExit('south', $oldCrypt);

        $oldCrypt->setExit('north', $start);

        $hallway1->setExit('south', $start);
        $hallway1->setExit('east', $echoHall);

        // Floor 2 connections - Central hub
        $echoHall->setExit('west', $hallway1);
        $echoHall->setExit('north', $guardianGate);
        $echoHall->setExit('east', $chapel);
        $echoHall->setExit('south', $shadowChamber);

        $chapel->setExit('west', $echoHall);
        $chapel->setExit('north', $armory);

        $armory->setExit('south', $chapel);

        $shadowChamber->setExit('north', $echoHall);

        // Floor 3 connections
        $guardianGate->setExit('south', $echoHall);
        $guardianGate->setExit('west', $ancientLibrary);
        $guardianGate->setExit('north', $flameApproach);

        $ancientLibrary->setExit('east', $guardianGate);

        // Floor 4 - The End
        $flameApproach->setExit('south', $guardianGate);
        $flameApproach->setExit('north', $finalBossWithMonster);

        $finalBossWithMonster->setExit('south', $flameApproach);

        return $start;
    }
}