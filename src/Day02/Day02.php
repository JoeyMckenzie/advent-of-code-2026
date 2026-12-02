<?php

declare(strict_types=1);

namespace AdventOfCode\Day02;

use AdventOfCode\LoadsInput;
use AdventOfCode\Solution;
use Override;

use function Psl\Dict\count_values;
use function Psl\invariant_violation;
use function Psl\Str\Byte\chunk;
use function Psl\Str\Byte\trim;
use function Psl\Vec\map;

/**
 * Fulminating Farmland: a robot hops between waypoints that repeat in the colors `roygbv`.
 */
final readonly class Day02 implements Solution
{
    use LoadsInput;

    /**
     * Each waypoint color's position in the repeating `roygbv` cycle.
     */
    private const array COLORS = ['r' => 0, 'o' => 1, 'y' => 2, 'g' => 3, 'b' => 4, 'v' => 5];

    /**
     * The number of waypoints before the colors repeat.
     */
    private const int CYCLE_LENGTH = 6;

    /**
     * Returns the total distance the program moves the robot, starting at a red waypoint.
     */
    #[Override]
    public function partOne(string $input): int
    {
        $position = 0;
        $distance = 0;

        foreach (self::program($input) as $target) {
            $distance += self::distance($position, $target);
            $position = $target;
        }

        return $distance;
    }

    /**
     * Returns the distance travelled when each move uses the remaining instruction that goes furthest.
     */
    #[Override]
    public function partTwo(string $input): int
    {
        $program = self::program($input);
        $remaining = count_values($program);
        $position = 0;
        $distance = 0;

        // Every instruction is used exactly once; only the order changes.
        foreach ($program as $_) {
            $target = self::furthestRemaining($remaining, $position);
            $remaining[$target] = ($remaining[$target] ?? 0) - 1;

            $distance += self::distance($position, $target);
            $position = $target;
        }

        return $distance;
    }

    /**
     * Parses the program into the cycle position of each instruction's color.
     *
     * @return list<int>
     */
    private static function program(string $input): array
    {
        return map(chunk(trim($input)), static function (string $color): int {
            $target = self::COLORS[$color] ?? null;

            if ($target === null) {
                invariant_violation('Unknown waypoint color "%s".', $color);
            }

            return $target;
        });
    }

    /**
     * Returns the distance from one waypoint to the very next waypoint of the target color.
     */
    private static function distance(int $from, int $to): int
    {
        // Count the steps forward around the cycle; adding a lap keeps the remainder non-negative.
        $steps = ($to - $from + self::CYCLE_LENGTH) % self::CYCLE_LENGTH;

        // The robot always moves, so its own color is a full lap away rather than zero steps.
        if ($steps === 0) {
            return self::CYCLE_LENGTH;
        }

        return $steps;
    }

    /**
     * Picks the remaining color furthest ahead of the robot.
     *
     * The furthest color is the robot's own (a full lap), then the one just behind it, and so on,
     * so this walks backwards around the cycle from the current position.
     *
     * @param array<int, int> $remaining How many instructions of each color are left.
     */
    private static function furthestRemaining(array $remaining, int $position): int
    {
        for ($back = 0; $back < self::CYCLE_LENGTH; $back++) {
            $color = ($position - $back + self::CYCLE_LENGTH) % self::CYCLE_LENGTH;

            if (($remaining[$color] ?? 0) > 0) {
                return $color;
            }
        }

        invariant_violation('No instructions remain.');
    }
}
