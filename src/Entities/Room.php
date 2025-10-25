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

    public function hasMonster(): bool
    {
        return $this->monster !== null && $this->monster->isAlive();
    }

    public function getMonster(): ?Monster
    {
        return $this->monster;
    }

    public function setExit(string $direction, Room $room): void
    {
        $this->exits[$direction] = $room;
    }

    public function getExits(): array
    {
        return array_keys($this->exits);
    }

    public function getExit(string $direction): ?Room
    {
        return $this->exits[$direction] ?? null;
    }

    public function isVisited(): bool
    {
        return $this->visited;
    }

    public function markVisited(): void
    {
        $this->visited = true;
    }

    public function getTreasure(): ?string
    {
        $treasure = $this->treasure;
        $this->treasure = null; // Looten mag alleen 1x
        return $treasure;
    }

    public function hasTreasure(): bool
    {
        return $this->treasure !== null;
    }



}