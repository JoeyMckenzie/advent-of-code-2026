<?php

declare(strict_types=1);

namespace AdventOfCode\Tests\Day02;

use AdventOfCode\Day02\Day02;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

/**
 * Checks day two against the puzzle's examples.
 */
final class Day02Test extends TestCase
{
    /**
     * Part one sums the distance to the next waypoint of each color in the program.
     */
    #[Test]
    #[TestWith(['obbvb', 16])]
    #[TestWith(['roygbv', 11])]
    #[TestWith(['vbgyor', 30])]
    #[TestWith(['vvvvvv', 35])]
    public function partOneSumsTheTravelledDistance(string $program, int $distance): void
    {
        self::assertSame($distance, new Day02()->partOne("{$program}\n"));
    }

    /**
     * Part two reorders the program so every move picks the remaining color that is furthest away.
     */
    #[Test]
    #[TestWith(['rybryb', 32])]
    #[TestWith(['vrvbvg', 33])]
    #[TestWith(['groovyyoyo', 55])]
    #[TestWith(['roygbvroygbvroygbv', 103])]
    public function partTwoSumsTheGreedilyReorderedDistance(string $program, int $distance): void
    {
        self::assertSame($distance, new Day02()->partTwo("{$program}\n"));
    }
}
