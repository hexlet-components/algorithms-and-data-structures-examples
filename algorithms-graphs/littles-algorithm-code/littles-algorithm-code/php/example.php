<?php

declare(strict_types=1);

class Node
{
    public array $matrix;

    public int|float $bound;

    public array $route;

    public function __construct(array $matrix, int|float $bound, array $route)
    {
        $this->matrix = $matrix;
        $this->bound = $bound;
        $this->route = $route;
    }

    public static function sumFinites(array $values): int|float
    {
        return array_sum(array_filter($values, 'is_finite'));
    }

    public static function rowMins(array $matrix): array
    {
        return array_map('min', $matrix);
    }

    public static function columnMins(array $matrix): array
    {
        return array_map('min', array_map(null, ...$matrix));
    }

    public static function reduceRows(array &$matrix, array $mins): void
    {
        foreach ($matrix as $row => $values) {
            if (!is_finite($mins[$row])) {
                continue;
            }

            foreach ($values as $column => $value) {
                $matrix[$row][$column] = $value - $mins[$row];
            }
        }
    }

    public static function reduceColumns(array &$matrix, array $mins): void
    {
        foreach ($matrix as $row => $values) {
            foreach ($values as $column => $value) {
                if (is_finite($mins[$column])) {
                    $matrix[$row][$column] = $value - $mins[$column];
                }
            }
        }
    }

    public static function reduce(array &$matrix): int|float
    {
        $rowMins = self::rowMins($matrix);
        self::reduceRows($matrix, $rowMins);

        $columnMins = self::columnMins($matrix);
        self::reduceColumns($matrix, $columnMins);

        return self::sumFinites($rowMins) + self::sumFinites($columnMins);
    }

    public function cellWithMaxPenalty(): ?array
    {
        $maxPenalty = -INF;
        $cell = null;
        $size = count($this->matrix);

        for ($row = 0; $row < $size; $row++) {
            for ($column = 0; $column < $size; $column++) {
                if ($this->matrix[$row][$column] != 0) {
                    continue;
                }

                $rowMin = INF;
                $columnMin = INF;

                for ($i = 0; $i < $size; $i++) {
                    if (is_finite($this->matrix[$row][$i]) && $i !== $column) {
                        $rowMin = min($rowMin, $this->matrix[$row][$i]);
                    }

                    if (is_finite($this->matrix[$i][$column]) && $i !== $row) {
                        $columnMin = min($columnMin, $this->matrix[$i][$column]);
                    }
                }

                $penalty = $rowMin + $columnMin;

                if ($maxPenalty < $penalty) {
                    $maxPenalty = $penalty;
                    $cell = [$row, $column, $maxPenalty];
                }
            }
        }

        return $cell;
    }
}

function findNextStartCity(array $edges, int $startCity): int
{
    foreach ($edges as $i => $edge) {
        if ($edge[1] === $startCity) {
            return $i;
        }
    }

    return -1;
}

function findNextEndCity(array $edges, int $endCity): int
{
    foreach ($edges as $i => $edge) {
        if ($edge[0] === $endCity) {
            return $i;
        }
    }

    return -1;
}

function getCloseEdges(array $route): array
{
    $result = [];
    $edges = $route;

    while (count($edges) > 0) {
        $length = 1;
        [$startCity, $endCity] = array_shift($edges);

        $index = findNextStartCity($edges, $startCity);

        while ($index !== -1) {
            $length++;
            $startCity = $edges[$index][0];
            array_splice($edges, $index, 1);
            $index = findNextStartCity($edges, $startCity);
        }

        $index = findNextEndCity($edges, $endCity);

        while ($index !== -1) {
            $length++;
            $endCity = $edges[$index][1];
            array_splice($edges, $index, 1);
            $index = findNextEndCity($edges, $endCity);
        }

        if ($length >= 2) {
            $result[] = [$endCity, $startCity];
        }
    }

    return $result;
}

function makeChildren(Node $minNode): array
{
    $cell = $minNode->cellWithMaxPenalty();
    assert($cell !== null);
    [$row, $column, $leftPenalty] = $cell;

    $leftMatrix = $minNode->matrix;
    $leftMatrix[$row][$column] = INF;
    Node::reduce($leftMatrix);
    $leftChild = new Node($leftMatrix, $minNode->bound + $leftPenalty, $minNode->route);

    $rightMatrix = $minNode->matrix;
    $rightMatrix[$column][$row] = INF;

    for ($i = 0; $i < count($rightMatrix); $i++) {
        $rightMatrix[$row][$i] = INF;
        $rightMatrix[$i][$column] = INF;
    }

    $rightRoute = array_merge($minNode->route, [[$row, $column]]);

    foreach (getCloseEdges($rightRoute) as [$currRow, $currColumn]) {
        $rightMatrix[$currRow][$currColumn] = INF;
    }

    $rightPenalty = Node::reduce($rightMatrix);
    $rightChild = new Node($rightMatrix, $minNode->bound + $rightPenalty, $rightRoute);

    return [$leftChild, $rightChild];
}

function little(array $matrix): ?array
{
    $rootMatrix = $matrix;
    $minBound = Node::reduce($rootMatrix);
    $priorityQueue = [new Node($rootMatrix, $minBound, [])];
    $record = null;

    while (count($priorityQueue) > 0) {
        $minIndex = 0;

        foreach ($priorityQueue as $i => $node) {
            if ($node->bound < $priorityQueue[$minIndex]->bound) {
                $minIndex = $i;
            }
        }

        $minNode = $priorityQueue[$minIndex];
        array_splice($priorityQueue, $minIndex, 1);

        if ($record !== null && $record['length'] <= $minNode->bound) {
            break;
        }

        if (count($minNode->route) === (count($matrix) - 2)) {
            foreach ($matrix as $row => $values) {
                foreach ($values as $column => $value) {
                    if (is_finite($minNode->matrix[$row][$column])) {
                        $minNode->bound += $minNode->matrix[$row][$column];
                        $minNode->route[] = [$row, $column];
                    }
                }
            }

            if ($record === null || $record['length'] > $minNode->bound) {
                $record = ['length' => $minNode->bound, 'route' => $minNode->route];
            }

            continue;
        }

        [$leftChild, $rightChild] = makeChildren($minNode);
        $priorityQueue[] = $leftChild;
        $priorityQueue[] = $rightChild;
    }

    return $record;
}

$matrix = [
    [INF, 27,  43,  16,  30,  26],
    [7,   INF, 16,  1,   30,  25],
    [20,  13,  INF, 35,  5,   0],
    [21,  16,  25,  INF, 18,  18],
    [12,  46,  27,  48,  INF, 5],
    [23,  5,   5,   9,   5,   INF],
];

$record = little($matrix);
assert($record !== null);
echo $record['length'] . "\n"; // 63
echo implode(' ', array_map(fn($edge) => "{$edge[0]}-{$edge[1]}", $record['route'])) . "\n"; // 0-3 1-0 4-5 2-4 3-2 5-1
