<?php

declare(strict_types=1);

function greedyValue(array $weights, array $values, int $capacity): int
{
    $total = 0;
    foreach ($weights as $i => $weight) {
        if ($weight <= $capacity) {
            $capacity -= $weight;
            $total += $values[$i];
        }
    }
    return $total;
}

$rows = [[greedyValue([10, 20, 30], [60, 100, 120], 50)], [100 + 120]];
$output = implode("\n", array_map(fn($row) => implode(',', $row), $rows));
echo $output . "\n";
if ($output !== "160\n220") {
    throw new RuntimeException('Unexpected result');
}
