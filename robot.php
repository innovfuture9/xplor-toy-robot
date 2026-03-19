#!/usr/bin/env php
<?php

declare(strict_types=1);

if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} else {
    spl_autoload_register(function (string $class): void {
        if (str_starts_with($class, 'ToyRobot\\')) {
            $file = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, 9)) . '.php';
            if (is_file($file)) {
                require $file;
            }
        }
    });
}

use ToyRobot\Simulator;

function readInput(): iterable
{
    global $argv;
    if (isset($argv[1]) && $argv[1] !== '-') {
        $path = $argv[1];
        if (!is_readable($path)) {
            fprintf(STDERR, "Error: Cannot read file '%s'%s", $path, PHP_EOL);
            exit(1);
        }
        $fp = fopen($path, 'r');
        try {
            while (($line = fgets($fp)) !== false) {
                yield $line;
            }
        } finally {
            fclose($fp);
        }
        return;
    }
    // stdin
    while (($line = fgets(STDIN)) !== false) {
        yield $line;
    }
}

$simulator = new Simulator();
foreach ($simulator->run(readInput()) as $output) {
    echo $output . PHP_EOL;
}
