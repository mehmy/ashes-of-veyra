# Ashes of Veyra: De Val van de Fakkel

Een text-based dungeon crawler game gebouwd met moderne PHP 8.1+, waarbij OOP principes, design patterns en clean architecture centraal staan.

## 📖 Het Verhaal

Eeuwen geleden was er een rijk genaamd Veyra, een land gebouwd rondom een eeuwige vlam die licht en orde schonk. Maar tijdens de Val van de Fakkel doofde het vuur — en daarmee verdween ook het geheugen van de wereld.

Jij wordt wakker diep in de catacomben onder het oude paleis van Veyra. Je weet niet wie je bent, alleen dat je een stem hoort die zegt: *"Zoek het vuur. Herstel wat verloren is."*

Je doel: Verken de ondergrondse ruïnes, versla Balthazar de Gevallen Engel, en ontsteek de Eerste Vlam opnieuw.

## 🎮 Gameplay

- **Dungeon Exploratie**: Navigeer door verschillende kamers met keuzes (north, south, east, west)
- **Turn-based Combat**: Vecht tegen verschillende vijanden met strategische stat-based combat
- **Progressie Systeem**: Level up, verbeter stats, en word sterker
- **Resource Management**: Vind healing potions om te overleven
- **Boss Battles**: Versla de Corrupted Knight en uiteindelijk Balthazar de Gevallen Engel

**Geschatte speeltijd**: 15-25 minuten

## 🚀 Installatie & Setup

### Vereisten
- PHP 8.1 of hoger
- Composer
- Terminal met ANSI color support

### Installatie
```bash
# Clone/download het project
cd dungeon-crawler

# Installeer dependencies
composer install

# Start het spel
php public/index.php
```
### Unit Tests Draaien
```bash
# Run alle tests
./vendor/bin/phpunit

# Met testdox output
./vendor/bin/phpunit --testdox
```
## 🏗️ Architectuur & Design

### Project Structuur
```
ashes-of-veyra/
├── public/
│   └── index.php              # Entry point, game loop
├── src/
│   ├── Entities/              # Domain entities (Player, Monster, Room)
│   ├── Factories/             # Factory Pattern implementaties
│   ├── Builders/              # Builder Pattern voor dungeon generatie
│   └── Services/              # Business logic (GameEngine, GameStats)
├── tests/
│   └── Unit/                  # Unit tests voor alle classes
├── composer.json              # Dependencies en autoloading
└── phpunit.xml               # PHPUnit configuratie
```
### Core Principes

#### 1. **Object-Oriented Programming (OOP)**

Alle game elementen zijn gemodelleerd als classes met duidelijke verantwoordelijkheden:

**Entities** - Domain objects die game state representeren:
- `Player`: Beheert speler stats, inventory, leveling
- `Monster`: Representeert vijanden met eigen stats en behavior
- `Room`: Container voor locaties, monsters, treasure en verbindingen

**Services** - Business logic en orchestration:
- `GameEngine`: Centrale game loop, coordinates alle actions
- `GameStats`: Tracked statistieken tijdens gameplay

#### 2. **Design Patterns**

**Factory Pattern** (`MonsterFactory`)
- **Waarom**: Centraliseer monster creatie logic
- **Voordeel**: Eén plek om stats te balanceren, makkelijk nieuwe monsters toevoegen
- **Implementatie**:
```php
public function create(string $type): Monster
{
    return match($type) {
        'goblin' => new Monster(...),
        'orc' => new Monster(...),
        // etc.
    };
}

```
**Builder Pattern** (`DungeonBuilder`)
- **Waarom**: Complex object (dungeon met verbonden rooms) stap voor stap construeren
- **Voordeel**: Scheidt dungeon constructie van representatie
- **Implementatie**: Maakt alle rooms en verbindt ze met `setExit()`

## 📊 Features

### Geïmplementeerd

✅ Complete dungeon crawler gameplay loop
✅ Turn-based combat systeem
✅ Leveling & stat progression
✅ Multiple monster types met verschillende difficulties
✅ Treasure system (healing potions)
✅ Room exploration met bidirectional navigation
✅ Colored terminal UI met health bars
✅ Win/lose conditions
✅ Comprehensive unit tests
✅ Factory & Builder patterns
✅ Modern PHP 8.1+ features


## 📝 License

This is an educational project created for assessment purposes.

---

**Veel speelplezier! Herstel de Vlam en red Veyra! 🔥**
