<?php

declare(strict_types=1);

namespace ToyRobot;

final class Robot
{
    private const TABLE_SIZE = 5;
    private const DIRECTIONS = ['NORTH', 'EAST', 'SOUTH', 'WEST'];

    private ?int $x = null;
    private ?int $y = null;
    private ?string $facing = null;

    public function place(int $x, int $y, string $facing): bool
    {
        if (!$this->isValidPosition($x, $y) || !$this->isValidFacing($facing)) {
            return false;
        }
        $this->x = $x;
        $this->y = $y;
        $this->facing = $facing;
        return true;
    }

    public function move(): bool
    {
        if (!$this->isPlaced()) {
            return false;
        }
        [$dx, $dy] = $this->getMoveDelta();
        $newX = $this->x + $dx;
        $newY = $this->y + $dy;
        if (!$this->isValidPosition($newX, $newY)) {
            return false; // Ignore move that would cause fall
        }
        $this->x = $newX;
        $this->y = $newY;
        return true;
    }

    public function left(): void
    {
        if (!$this->isPlaced()) {
            return;
        }
        $idx = array_search($this->facing, self::DIRECTIONS, true);
        $this->facing = self::DIRECTIONS[($idx + 3) % 4];
    }

    public function right(): void
    {
        if (!$this->isPlaced()) {
            return;
        }
        $idx = array_search($this->facing, self::DIRECTIONS, true);
        $this->facing = self::DIRECTIONS[($idx + 1) % 4];
    }

    public function report(): ?string
    {
        if (!$this->isPlaced()) {
            return null;
        }
        return "{$this->x},{$this->y},{$this->facing}";
    }

    public function isPlaced(): bool
    {
        return $this->x !== null && $this->y !== null && $this->facing !== null;
    }

    private function isValidPosition(int $x, int $y): bool
    {
        return $x >= 0 && $x < self::TABLE_SIZE && $y >= 0 && $y < self::TABLE_SIZE;
    }

    private function isValidFacing(string $facing): bool
    {
        return in_array($facing, self::DIRECTIONS, true);
    }

    private function getMoveDelta(): array
    {
        return match ($this->facing) {
            'NORTH' => [0, 1],
            'SOUTH' => [0, -1],
            'EAST' => [1, 0],
            'WEST' => [-1, 0],
            default => [0, 0],
        };
    }
}
