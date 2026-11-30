<?php

declare(strict_types=1);

namespace AdventOfCode;

use Override;
use RuntimeException;

use function array_map;
use function dirname;
use function explode;
use function file_get_contents;
use function is_file;
use function preg_match_all;
use function rtrim;
use function str_replace;
use function strlen;
use function substr;
use function trim;

/**
 * Loads a day's puzzle input and provides helpers for parsing it.
 *
 * The input lives next to the solution class as `input.txt`, following the PSR-4 layout:
 * `AdventOfCode\Day01\Day01` reads `src/Day01/input.txt`.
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
     * @throws RuntimeException When the input file is missing or unreadable.
     */
    #[Override]
    public function input(): string
    {
        $relativeClass = substr(static::class, offset: strlen('AdventOfCode\\'));
        $directory = dirname(str_replace(search: '\\', replace: '/', subject: $relativeClass));
        $path = __DIR__ . "/{$directory}/input.txt";

        $exists = is_file($path);
        $contents = $exists ? file_get_contents($path) : false;
        if ($contents === false) {
            throw new RuntimeException("Missing puzzle input at {$path}.");
        }

        return $contents;
    }

    /**
     * Splits the input into lines, ignoring the trailing newline and Windows line endings.
     *
     * @return list<string>
     */
    protected static function lines(string $input): array
    {
        $normalized = rtrim(str_replace(search: "\r\n", replace: "\n", subject: $input), characters: "\n");

        return $normalized === '' ? [] : explode("\n", $normalized);
    }

    /**
     * Splits the input into blank-line separated sections.
     *
     * @return list<string>
     */
    protected static function blocks(string $input): array
    {
        $normalized = trim(str_replace(search: "\r\n", replace: "\n", subject: $input), characters: "\n");

        return $normalized === '' ? [] : explode("\n\n", $normalized);
    }

    /**
     * Splits the input into a grid of single characters, indexed as `$grid[$row][$column]`.
     *
     * @return list<list<string>>
     */
    protected static function grid(string $input): array
    {
        return array_map(str_split(...), self::lines($input));
    }

    /**
     * Extracts every integer in the input, including negative ones, in order of appearance.
     *
     * @return list<int>
     */
    protected static function integers(string $input): array
    {
        $matches = [];
        preg_match_all('/-?\d+/', $input, $matches);

        return array_map(intval(...), $matches[0] ?? []);
    }
}
