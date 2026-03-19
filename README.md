# Toy Robot Simulator

A PHP simulation of a toy robot moving on a 5×5 tabletop. The robot executes `PLACE`, `MOVE`, `LEFT`, `RIGHT`, and `REPORT` commands and ignores any action that would make it fall off the table.

## Requirements

- PHP 8.0 or later

## Build

No build step. Ensure PHP is installed and on your PATH.

## Run

**From a file:**

```bash
php robot.php <filename>
```

**From stdin:**

```bash
php robot.php
# or
php robot.php -
```

Then type commands (one per line) and finish with Ctrl+D (Unix) or Ctrl+Z (Windows).

**Examples:**

```bash
php robot.php tests/data/example_a.txt
# Output: 0,1,NORTH

php robot.php tests/data/example_b.txt
# Output: 0,0,WEST

php robot.php tests/data/example_c.txt
# Output: 3,3,NORTH
```

## Test

**Option 1 – Example data (no Composer):** Run the example files and check the output:

```bash
php robot.php tests/data/example_a.txt
php robot.php tests/data/example_b.txt
php robot.php tests/data/example_c.txt
```

Expected outputs: `0,1,NORTH`, `0,0,WEST`, and `3,3,NORTH` respectively.

**Option 2 – PHPUnit tests in `tests/`:** Install dependencies, then run PHPUnit:

```bash
composer install
vendor/bin/phpunit
```

On Windows:

```bash
vendor\bin\phpunit
```

## Commands

| Command     | Description |
|------------|-------------|
| `PLACE X,Y,F` | Place the robot at (X,Y) facing F (NORTH, SOUTH, EAST, WEST). Origin (0,0) is the south-west corner. |
| `MOVE`     | Move one unit forward in the current direction. Ignored if that would go off the table. |
| `LEFT`     | Rotate 90° left. |
| `RIGHT`    | Rotate 90° right. |
| `REPORT`   | Print current position and facing (e.g. `3,3,NORTH`). |

All commands before the first valid `PLACE` are ignored.

## Project layout

- `src/Robot.php` – Robot state and command logic
- `src/Simulator.php` – Command parsing and execution
- `robot.php` – CLI entry (file or stdin)
- `composer.json` – Dependencies and autoload (optional; app runs without Composer)
- `phpunit.xml` – PHPUnit configuration
- `tests/data/` – Example input files (example_a, example_b, example_c)
- `tests/RobotTest.php` – Unit tests for `Robot`
- `tests/SimulatorTest.php` – Integration tests for full command sequences
