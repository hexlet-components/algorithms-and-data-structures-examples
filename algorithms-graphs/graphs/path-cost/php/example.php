<?php

declare(strict_types=1);

function pathCost(array $matrix, array $path): int
{
    $total = 0;
    for ($i = 1; $i < count($path); $i++) {
        $weight = $matrix[$path[$i - 1]][$path[$i]];
        if ($weight < 0) {
            return -1;
        }
        $total += $weight;
    }
    return $total;
}

$matrix = [[0, 4, -1], [-1, 0, 3], [-1, -1, 0]];
$rows = [[pathCost($matrix, [0, 1, 2])], [pathCost($matrix, [2, 1, 0])]];
$output = implode("\n", array_map(fn(array $row): string => implode(',', $row), $rows));
echo $output . "\n";
if ($output !== "7\n-1") {
    throw new RuntimeException('Unexpected result');
}
