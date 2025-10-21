<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Factories\MonsterFactory;

$factory = new MonsterFactory();

$goblin = $factory->create('goblin');

echo "Autoloading werkt.. Created: {$goblin->getName()}\n";