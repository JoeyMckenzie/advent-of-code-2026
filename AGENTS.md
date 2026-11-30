# Advent of Code 2026 (PHP 8.6 + mago)

This repo is a learning exercise in strict PHP with mago. Keep the strictness: fix the code, never loosen `mago.toml`, add ignores, or write baselines unless the user asks.

## Commands

- `composer check`: format check, lint, analyze, guard, and PHPUnit. Must pass before you call work done.
- `composer fmt` formats; `composer lint:fix` applies linter auto-fixes.
- `vendor/bin/mago lint --explain <rule>` explains a lint rule.
- `composer aoc -- N` runs day N against `src/DayNN/input.txt`.

## Layout and conventions

- Each day is `src/DayNN/DayNN.php`: a `final readonly class DayNN implements AdventOfCode\Solution` that uses the `AdventOfCode\LoadsInput` trait, with only `partOne` and `partTwo` public (both `#[Override]`). Parse with the trait's helpers (`lines`, `blocks`, `grid`, `integers`) and add new shared parsing helpers to the trait. Helpers are private methods or classes in the same `AdventOfCode\DayNN` namespace. `src/Day00` is the reference example.
- Register each day in the `match` in `bin/aoc.php`.
- Tests go in `tests/DayNN/DayNNTest.php`: a `final` `TestCase` using `#[Test]` attributes and `self::assert*`, with the puzzle's examples as cases.
- `src/` may use only PHP built-ins and this project (no Composer packages); tests may add PHPUnit. The guard enforces this.
- Every declaration needs a docblock, every file `declare(strict_types=1);`.
- `src/DayNN/input.txt` holds personal puzzle inputs. They are git-ignored; never commit or print them in full.
