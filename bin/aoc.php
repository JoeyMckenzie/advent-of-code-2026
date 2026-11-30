<?php

declare(strict_types=1);

use AdventOfCode\Day00\Day00;

require __DIR__ . '/../vendor/autoload.php';

$day = (int) ($argv[1] ?? 0);

// Register each new day here.
$solution = match ($day) {
    0 => new Day00(),
    default => null,
};

if ($solution === null) {
    fwrite(STDERR, "No solution registered for day {$day}.\n");
    exit(1);
}

try {
    $input = $solution->input();
} catch (RuntimeException $exception) {
    fwrite(STDERR, "{$exception->getMessage()}\n");
    exit(1);
}

echo "Day {$day}\n";
echo "  Part one: {$solution->partOne($input)}\n";
echo "  Part two: {$solution->partTwo($input)}\n";
