<?php

declare(strict_types=1);

namespace AdventOfCode\Tests\Day00;

use AdventOfCode\Day00\Day00;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Checks the sample solution against the puzzle's examples.
 */
final class Day00Test extends TestCase
{
    /**
     * Examples from the puzzle text for part one.
     *
     * @return iterable<string, array{string, int}>
     */
    public static function partOneExamples(): iterable
    {
        yield 'balanced' => ['(())', 0];
        yield 'up three' => ['(((', 3];
        yield 'down into the basement' => ['))(', -1];
        yield 'deep basement' => [')())())', -3];
    }

    /**
     * Part one returns the final floor.
     */
    #[Test]
    #[DataProvider('partOneExamples')]
    public function partOneReturnsTheFinalFloor(string $input, int $expected): void
    {
        self::assertSame($expected, new Day00()->partOne($input));
    }

    /**
     * Part two returns the position of the first basement entry.
     */
    #[Test]
    public function partTwoFindsTheFirstBasementEntry(): void
    {
        self::assertSame(1, new Day00()->partTwo(')'));
        self::assertSame(5, new Day00()->partTwo('()())'));
    }
}
