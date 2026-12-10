<?php

declare(strict_types=1);

function priority(int $row, int $column, int $elapsed, int $goalRow, int $goalColumn): int
{
    $remaining = abs($row - $goalRow) + abs($column - $goalColumn);
    return $elapsed + $remaining;
}

$rows = [
    [priority(0, 1, 2, 2, 2)],
    [priority(1, 2, 3, 2, 2)],
];
$output = implode("\n", array_map(fn($row) => implode(',', $row), $rows));
echo $output . "\n";
if ($output !== "5\n4") {
    throw new RuntimeException('Unexpected result');
}
