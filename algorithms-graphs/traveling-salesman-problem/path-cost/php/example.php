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

$matrix = [[0, 10, 15, 20], [10, 0, 35, 25], [15, 35, 0, 30], [20, 25, 30, 0]];
$rows = [[pathCost($matrix, [0, 1, 2, 3, 0])], [pathCost($matrix, [0, 1, 3, 2, 0])], [pathCost($matrix, [0, 1, 3, 2])]];
$output = implode("\n", array_map(fn($row) => implode(',', $row), $rows));
echo $output . "\n";
if ($output !== "95\n80\n65") {
    throw new RuntimeException('Unexpected result');
}
