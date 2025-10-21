<?php

namespace App\Entities;

class Room
{
    private array $exits = [];
    private bool $visited = false;
    public function __construct(
        private string $name,
        private string $description,
        private ?Monster $monster = null,
        private ?string $treasure = null,
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getMonster(): ?Monster
    {
        return $this->monster;
    }

    public function getTreasure(): ?string
    {
        return $this->treasure;
    }


}