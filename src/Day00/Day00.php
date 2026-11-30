<?php

declare(strict_types=1);

namespace AdventOfCode\Day00;

use AdventOfCode\LoadsInput;
use AdventOfCode\Solution;
use Override;

use function Psl\Str\Byte\chunk;
use function Psl\Str\Byte\trim;

/**
 * Sample solution (AoC 2015, day 1) showing the conventions every day follows.
 */
final readonly class Day00 implements Solution
{
    use LoadsInput;

    /**
     * Returns the floor Santa ends up on.
     */
    #[Override]
    public function partOne(string $input): int
    {
        $floor = 0;

        foreach (chunk(trim($input)) as $instruction) {
            $floor += $instruction === '(' ? 1 : -1;
        }

        return $floor;
    }

    /**
     * Returns the 1-based position of the first instruction that enters the basement.
     */
    #[Override]
    public function partTwo(string $input): int
    {
        $floor = 0;

        foreach (chunk(trim($input)) as $index => $instruction) {
            $floor += $instruction === '(' ? 1 : -1;

            if ($floor < 0) {
                return $index + 1;
            }
        }

        return -1;
    }
}
