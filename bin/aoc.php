<?php

declare(strict_types=1);

use AdventOfCode\Day01\Day01;
use AdventOfCode\Day02\Day02;
use Psl\Exception\ExceptionInterface;
use Psl\IO;

require __DIR__ . '/../vendor/autoload.php';

$day = (int) ($argv[1] ?? 0);

// Register each new day here.
$solution = match ($day) {
    1 => new Day01(),
    2 => new Day02(),
    default => null,
};

if ($solution === null) {
    IO\write_error_line('No solution registered for day %d.', $day);
    exit(1);
}

try {
    $input = $solution->input();
} catch (ExceptionInterface $exception) {
    IO\write_error_line($exception->getMessage());
    exit(1);
}

IO\write_line('Day %d', $day);
IO\write_line('  Part one: %s', $solution->partOne($input));
IO\write_line('  Part two: %s', $solution->partTwo($input));
