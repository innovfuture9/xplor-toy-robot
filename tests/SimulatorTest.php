<?php

declare(strict_types=1);

namespace ToyRobot\Tests;

use PHPUnit\Framework\TestCase;
use ToyRobot\Simulator;

final class SimulatorTest extends TestCase
{
    public function testExampleA(): void
    {
        $sim = new Simulator();
        $lines = ["PLACE 0,0,NORTH\n", "MOVE\n", "REPORT\n"];
        $outputs = iterator_to_array($sim->run($lines));
        $this->assertSame(['0,1,NORTH'], $outputs);
    }

    public function testExampleB(): void
    {
        $sim = new Simulator();
        $lines = ["PLACE 0,0,NORTH\n", "LEFT\n", "REPORT\n"];
        $outputs = iterator_to_array($sim->run($lines));
        $this->assertSame(['0,0,WEST'], $outputs);
    }

    public function testExampleC(): void
    {
        $sim = new Simulator();
        $lines = [
            "PLACE 1,2,EAST\n",
            "MOVE\n",
            "MOVE\n",
            "LEFT\n",
            "MOVE\n",
            "REPORT\n",
        ];
        $outputs = iterator_to_array($sim->run($lines));
        $this->assertSame(['3,3,NORTH'], $outputs);
    }

    public function testCommandsBeforePlaceIgnored(): void
    {
        $sim = new Simulator();
        $lines = ["MOVE\n", "LEFT\n", "REPORT\n", "PLACE 2,2,NORTH\n", "REPORT\n"];
        $outputs = iterator_to_array($sim->run($lines));
        $this->assertSame(['2,2,NORTH'], $outputs);
    }

    public function testInvalidPlaceThenValidPlace(): void
    {
        $sim = new Simulator();
        $lines = ["PLACE 10,10,NORTH\n", "REPORT\n", "PLACE 1,1,SOUTH\n", "REPORT\n"];
        $outputs = iterator_to_array($sim->run($lines));
        $this->assertSame(['1,1,SOUTH'], $outputs);
    }
}
