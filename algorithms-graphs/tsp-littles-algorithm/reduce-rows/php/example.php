<?php

declare(strict_types=1);

function reduceRows(array &$matrix): int
{
    $bound = 0;
    foreach ($matrix as &$row) {
        $minimum = min(array_filter($row, fn($value) => $value >= 0));
        $bound += $minimum;
        foreach ($row as &$value) {
            if ($value >= 0) {
                $value -= $minimum;
            }
        }
        unset($value);
    }
    unset($row);
    return $bound;
}

$matrix = [[-1, 2, 7], [3, -1, 4], [5, 6, -1]];
$bound = reduceRows($matrix);
$rows = [[$bound], $matrix[0]];
$output = implode("\n", array_map(fn($row) => implode(',', $row), $rows));
echo $output . "\n";
if ($output !== "10\n-1,0,5") {
    throw new RuntimeException('Unexpected result');
}
