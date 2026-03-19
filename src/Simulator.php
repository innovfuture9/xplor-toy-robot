<?php

declare(strict_types=1);

namespace ToyRobot;

final class Simulator
{
    private Robot $robot;

    public function __construct()
    {
        $this->robot = new Robot();
    }

    public function execute(string $command): ?string
    {
        $command = trim($command);
        if ($command === '') {
            return null;
        }

        $upper = strtoupper($command);

        if (str_starts_with($upper, 'PLACE ')) {
            $this->executePlace(substr($command, 6));
            return null;
        }

        if (!$this->robot->isPlaced()) {
            return null;
        }

        return match ($upper) {
            'MOVE' => $this->robot->move() ? null : null,
            'LEFT' => $this->robot->left(),
            'RIGHT' => $this->robot->right(),
            'REPORT' => $this->robot->report(),
            default => null,
        };
    }

    private function executePlace(string $args): bool
    {
        $parts = array_map('trim', explode(',', $args));
        if (count($parts) !== 3) {
            return false;
        }
        $x = filter_var($parts[0], FILTER_VALIDATE_INT);
        $y = filter_var($parts[1], FILTER_VALIDATE_INT);
        $facing = strtoupper($parts[2]);
        if ($x === false || $y === false) {
            return false;
        }
        return $this->robot->place($x, $y, $facing);
    }

    public function run(iterable $lines): iterable
    {
        foreach ($lines as $line) {
            $output = $this->execute($line);
            if ($output !== null) {
                yield $output;
            }
        }
    }
}
