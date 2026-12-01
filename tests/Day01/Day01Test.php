<?php

declare(strict_types=1);

namespace AdventOfCode\Tests\Day01;

use AdventOfCode\Day01\Day01;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Checks day one against the puzzle's example.
 */
final class Day01Test extends TestCase
{
    /**
     * The example ID list from the puzzle text.
     */
    private const string EXAMPLE = "57\n57\n55\n57\n76\n78\n57\n45\n43\n78\n43\n76\n43\n78\n57\n45\n57\n76\n43\n43\n76\n";

    /**
     * Part one multiplies the three most frequent IDs: 57, 43, and 76.
     */
    #[Test]
    public function partOneMultipliesTheThreeMostCommonIds(): void
    {
        self::assertSame(186_276, new Day01()->partOne(self::EXAMPLE));
    }

    /**
     * Part two multiplies the three least frequent IDs: 55, 45, and 78.
     */
    #[Test]
    public function partTwoMultipliesTheThreeLeastCommonIds(): void
    {
        self::assertSame(193_050, new Day01()->partTwo(self::EXAMPLE));
    }
}
