<?php

declare(strict_types=1);

namespace AdventOfCode;

/**
 * A single day's puzzle, with one method per part.
 *
 * @api
 */
interface Solution
{
    /**
     * Solves part one for the given puzzle input.
     */
    public function partOne(string $input): int|string;

    /**
     * Solves part two for the given puzzle input.
     */
    public function partTwo(string $input): int|string;
}
