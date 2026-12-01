<?php

declare(strict_types=1);

namespace AdventOfCode\Day01;

use AdventOfCode\LoadsInput;
use AdventOfCode\Solution;
use Override;

use function Psl\Dict\count_values;
use function Psl\Dict\sort;
use function Psl\Vec\keys;
use function Psl\Vec\reverse;
use function Psl\Vec\take;

/**
 * Dusty Shed: tallies container IDs, one per line.
 */
final readonly class Day01 implements Solution
{
    use LoadsInput;

    /**
     * Returns the product of the three most frequent container IDs.
     */
    #[Override]
    public function partOne(string $input): int
    {
        return self::product(take(reverse(self::idsByFrequency($input)), n: 3));
    }

    /**
     * Returns the product of the three least frequent container IDs.
     */
    #[Override]
    public function partTwo(string $input): int
    {
        return self::product(take(self::idsByFrequency($input), n: 3));
    }

    /**
     * Lists the distinct container IDs from least to most frequent.
     *
     * @return list<int>
     */
    private static function idsByFrequency(string $input): array
    {
        return keys(sort(count_values(self::integers($input))));
    }

    /**
     * Multiplies the given IDs together.
     *
     * @param list<int> $ids
     */
    private static function product(array $ids): int
    {
        $product = 1;

        foreach ($ids as $id) {
            $product *= $id;
        }

        return $product;
    }
}
