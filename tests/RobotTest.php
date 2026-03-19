<?php

declare(strict_types=1);

namespace ToyRobot\Tests;

use PHPUnit\Framework\TestCase;
use ToyRobot\Robot;

final class RobotTest extends TestCase
{
    private Robot $robot;

    protected function setUp(): void
    {
        $this->robot = new Robot();
    }

    public function testPlaceValid(): void
    {
        $this->assertTrue($this->robot->place(0, 0, 'NORTH'));
        $this->assertSame('0,0,NORTH', $this->robot->report());
    }

    public function testPlaceInvalidPositionIgnored(): void
    {
        $this->assertFalse($this->robot->place(-1, 0, 'NORTH'));
        $this->assertFalse($this->robot->place(5, 0, 'NORTH'));
        $this->assertFalse($this->robot->place(0, -1, 'NORTH'));
        $this->assertFalse($this->robot->place(0, 5, 'NORTH'));
        $this->assertFalse($this->robot->isPlaced());
    }

    public function testMoveBeforePlaceIgnored(): void
    {
        $this->robot->move();
        $this->assertNull($this->robot->report());
    }

    public function testMoveNorth(): void
    {
        $this->robot->place(0, 0, 'NORTH');
        $this->robot->move();
        $this->assertSame('0,1,NORTH', $this->robot->report());
    }

    public function testMoveOffTableIgnored(): void
    {
        $this->robot->place(0, 4, 'NORTH');
        $this->robot->move(); // would go to 0,5 - ignored
        $this->assertSame('0,4,NORTH', $this->robot->report());
    }

    public function testLeftRotation(): void
    {
        $this->robot->place(0, 0, 'NORTH');
        $this->robot->left();
        $this->assertSame('0,0,WEST', $this->robot->report());
    }

    public function testRightRotation(): void
    {
        $this->robot->place(0, 0, 'NORTH');
        $this->robot->right();
        $this->assertSame('0,0,EAST', $this->robot->report());
    }

    public function testExampleA(): void
    {
        $this->robot->place(0, 0, 'NORTH');
        $this->robot->move();
        $this->assertSame('0,1,NORTH', $this->robot->report());
    }

    public function testExampleB(): void
    {
        $this->robot->place(0, 0, 'NORTH');
        $this->robot->left();
        $this->assertSame('0,0,WEST', $this->robot->report());
    }

    public function testExampleC(): void
    {
        $this->robot->place(1, 2, 'EAST');
        $this->robot->move();
        $this->robot->move();
        $this->robot->left();
        $this->robot->move();
        $this->assertSame('3,3,NORTH', $this->robot->report());
    }
}
