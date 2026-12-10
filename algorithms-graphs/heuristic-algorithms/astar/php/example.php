<?php

declare(strict_types=1);

function astar(array $map, int $fromRow, int $fromColumn, int $toRow, int $toColumn): ?array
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

        return !isset($visited[$pack($row, $column)]);
    };

    $minDistance = fn(int $fromRow, int $fromColumn, int $toRow, int $toColumn): float => hypot(
        $toRow - $fromRow,
        $toColumn - $fromColumn,
    );

    $priorityQueue = [[
        'priority' => $minDistance($fromRow, $fromColumn, $toRow, $toColumn),
        'elapsed' => 0,
        'cell' => $pack($fromRow, $fromColumn),
        'path' => [],
    ]];

    while (count($priorityQueue) > 0) {
        $minIndex = 0;

        foreach ($priorityQueue as $i => $item) {
            if ($item['priority'] < $priorityQueue[$minIndex]['priority']) {
                $minIndex = $i;
            }
        }

        $top = $priorityQueue[$minIndex];
        array_splice($priorityQueue, $minIndex, 1);

        [$row, $column] = $unpack($top['cell']);
        $path = array_merge($top['path'], [$top['cell']]);

        if ($row === $toRow && $column === $toColumn) {
            return $path;
        }

        $visited[$top['cell']] = true;

        $tryAddCell = function (int $nextRow, int $nextColumn) use (
            &$priorityQueue,
            $map,
            $top,
            $path,
            $pack,
            $isValidNeighbour,
            $minDistance,
            $toRow,
            $toColumn,
        ): void {
            if (!$isValidNeighbour($nextRow, $nextColumn)) {
                return;
            }

            $elapsed = $top['elapsed'] + $map[$nextRow][$nextColumn];
            $remaining = $minDistance($nextRow, $nextColumn, $toRow, $toColumn);

            $priorityQueue[] = [
                'priority' => $elapsed + $remaining,
                'elapsed' => $elapsed,
                'cell' => $pack($nextRow, $nextColumn),
                'path' => $path,
            ];
        };

        $tryAddCell($row - 1, $column);
        $tryAddCell($row + 1, $column);
        $tryAddCell($row, $column - 1);
        $tryAddCell($row, $column + 1);
    }

    return null;
}

$map = [
    [1, 1, 2, 2,   2,   2,   2,   2, 2, 1],
    [1, 1, 2, 2,   2,   2,   2,   2, 2, 1],
    [1, 1, 1, 999, 999, 999, 999, 2, 2, 1],
    [1, 1, 1, 1,   1,   3,   999, 2, 1, 1],
    [1, 1, 1, 1,   1,   3,   999, 1, 1, 3],
    [1, 1, 1, 1,   2,   3,   999, 1, 2, 3],
    [1, 1, 1, 1,   2,   3,   999, 1, 3, 4],
    [1, 1, 1, 1,   1,   3,   3,   1, 3, 4],
    [1, 1, 1, 1,   1,   3,   3,   1, 3, 4],
    [1, 1, 1, 1,   1,   1,   1,   1, 1, 4],
];

$path = astar($map, 5, 4, 0, 9);
assert($path !== null);
echo implode(' ', $path) . "\n"; // 5:4 6:4 7:4 7:5 7:6 7:7 6:7 5:7 4:7 4:8 3:8 3:9 2:9 1:9 0:9
