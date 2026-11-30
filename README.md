# Advent of Code 2026

Solutions in PHP 8.6, held to the strictest settings of [mago](https://mago.carthage.software/1.62.0/en/guide/getting-started/) (formatter, linter, analyzer, and guard).

## Setup

```sh
devenv shell
```

This opens a shell with PHP 8.6 and Composer, and installs dependencies on first entry. Without devenv, install PHP 8.6 and Composer yourself and run `composer install`.

## Adding a day

1. Create `src/DayNN/DayNN.php`: a `final readonly class DayNN implements Solution` with only `partOne` and `partTwo` public.
2. Add tests in `tests/DayNN/DayNNTest.php`.
3. Register the class in the `match` in `bin/aoc.php`.
4. Save your puzzle input to `inputs/dayNN.txt` (git-ignored).

`src/Day00` is a worked example.

## Commands

| Command | What it does |
| --- | --- |
| `composer aoc -- 1` | Run day 1 against `inputs/day01.txt` |
| `composer fmt` | Format the code |
| `composer lint` / `composer lint:fix` | Lint, optionally applying auto-fixes |
| `composer analyze` | Static analysis |
| `composer guard` | Architecture rules |
| `composer test` | PHPUnit |
| `composer check` | Everything above, as CI runs it |
