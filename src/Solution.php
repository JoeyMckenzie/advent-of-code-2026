<?php

declare(strict_types=1);

namespace AdventOfCode;

use Psl\Exception\ExceptionInterface;

/**
 * A single day's puzzle, with one method per part.
 *
 * Implementations use the {@see LoadsInput} trait, which supplies `input()`.
 *
 * @api
 */
interface Solution
{
    /**
     * Reads this day's puzzle input.
     *
     * @throws ExceptionInterface When the input file is missing or unreadable.
     */
    public function input(): string;

    /**
     * Solves part one for the given puzzle input.
     */
    public function partOne(string $input): int|string;

    /**
     * Solves part two for the given puzzle input.
     */
    public function partTwo(string $input): int|string;
}
