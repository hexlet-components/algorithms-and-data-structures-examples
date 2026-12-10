<?php

declare(strict_types=1);

function bfs(array $map, int $fromRow, int $fromColumn, int $toRow, int $toColumn): ?array
{
    $pack = fn(int $row, int $column): string => "$row:$column";
    $unpack = fn(string $cell): array => array_map('intval', explode(':', $cell));

    $visited = [];

    $isValidNeighbour = function (int $row, int $column) use ($map, &$visited, $pack): bool {
        if ($row < 0 || $row >= count($map)) {
            return false;
        }

        if ($column < 0 || $column >= count($map[$row])) {
            return false;
        }

        if (isset($visited[$pack($row, $column)])) {
            return false;
        }

        return $map[$row][$column] === 0;
    };

    $initialCell = $pack($fromRow, $fromColumn);
    $step = [$initialCell => [$initialCell]];
    $visited[$initialCell] = true;

    while (count($step) > 0) {
        $nextStep = [];

        $tryAddCell = function (int $row, int $column, array $path) use (
            &$nextStep,
            &$visited,
            $pack,
            $isValidNeighbour,
        ): void {
            if ($isValidNeighbour($row, $column)) {
                $cell = $pack($row, $column);
                $nextStep[$cell] = array_merge($path, [$cell]);
                $visited[$cell] = true;
            }
        };

        foreach ($step as $cell => $path) {
            [$row, $column] = $unpack($cell);

            if ($row === $toRow && $column === $toColumn) {
                return $path;
            }

            $tryAddCell($row - 1, $column, $path);
            $tryAddCell($row + 1, $column, $path);
            $tryAddCell($row, $column - 1, $path);
            $tryAddCell($row, $column + 1, $path);
        }

        $step = $nextStep;
    }

    return null; // если путь не найден
}

$map = [
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 1, 1, 1, 0, 0, 0],
    [0, 0, 0, 0, 1, 0, 0, 0],
    [0, 0, 0, 0, 1, 1, 1, 1],
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 0, 0, 0, 0, 0, 0],
];

$path = bfs($map, 5, 3, 2, 6);
assert($path !== null);
echo implode(' ', $path) . "\n";
