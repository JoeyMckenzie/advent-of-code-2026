<?php

declare(strict_types=1);

namespace AdventOfCode;

use Override;
use Psl\Exception\ExceptionInterface;
use Psl\Regex\Exception\ExceptionInterface as RegexException;

use function Psl\File\read;
use function Psl\invariant;
use function Psl\invariant_violation;
use function Psl\Regex\every_match;
use function Psl\Str\Byte\before_last;
use function Psl\Str\Byte\chunk;
use function Psl\Str\Byte\replace;
use function Psl\Str\Byte\split;
use function Psl\Str\Byte\strip_prefix;
use function Psl\Str\Byte\trim;
use function Psl\Str\Byte\trim_right;
use function Psl\Type\int;
use function Psl\Type\shape;
use function Psl\Vec\map;

/**
 * Loads a day's puzzle input and provides helpers for parsing it.
 *
 * The input lives next to the solution class as `input.txt`, following the PSR-4 layout:
 * `AdventOfCode\Day01\Day01` reads `src/Day01/input.txt`.
 *
 * Parsing uses PSL's byte-oriented string functions, since puzzle inputs are plain ASCII.
 *
 * @api
 *
 * @require-implements Solution
 */
trait LoadsInput
{
    /**
     * Reads this day's puzzle input from the `input.txt` beside the solution class.
     *
     * @throws ExceptionInterface When the input file is missing or unreadable.
     */
    #[Override]
    public function input(): string
    {
        $namespace = before_last(strip_prefix(static::class, prefix: 'AdventOfCode\\'), needle: '\\');
        invariant($namespace !== null, message: 'Solutions must live in a namespace below AdventOfCode.');
        $directory = replace($namespace, needle: '\\', replacement: '/');

        return read(__DIR__ . "/{$directory}/input.txt");
    }

    /**
     * Splits the input into lines, ignoring the trailing newline and Windows line endings.
     *
     * @return list<string>
     */
    protected static function lines(string $input): array
    {
        $normalized = trim_right(replace($input, needle: "\r\n", replacement: "\n"), charMask: "\n");

        return $normalized === '' ? [] : split($normalized, delimiter: "\n");
    }

    /**
     * Splits the input into blank-line separated sections.
     *
     * @return list<string>
     */
    protected static function blocks(string $input): array
    {
        $normalized = trim(replace($input, needle: "\r\n", replacement: "\n"), charMask: "\n");

        return $normalized === '' ? [] : split($normalized, delimiter: "\n\n");
    }

    /**
     * Splits the input into a grid of single characters, indexed as `$grid[$row][$column]`.
     *
     * @return list<list<string>>
     */
    protected static function grid(string $input): array
    {
        return map(self::lines($input), chunk(...));
    }

    /**
     * Extracts every integer in the input, including negative ones, in order of appearance.
     *
     * @return list<int>
     */
    protected static function integers(string $input): array
    {
        try {
            $matches = every_match($input, pattern: '/-?\d+/', captureGroups: shape([0 => int()])) ?? [];
        } catch (RegexException $exception) {
            invariant_violation('Could not extract integers: %s', $exception->getMessage());
        }

        return map(
            $matches,
            /** @param array{0: int} $match */
            static fn(array $match): int => $match[0],
        );
    }
}
