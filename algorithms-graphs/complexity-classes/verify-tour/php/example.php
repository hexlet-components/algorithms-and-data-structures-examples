<?php

declare(strict_types=1);

function verifyTour(array $matrix, array $tour, int $limit): bool
{
    $n = count($matrix);
    if (count($tour) !== ($n + 1) || $tour[0] !== $tour[$n]) {
        return false;
    }
    $seen = [];
    $total = 0;
    for ($i = 0; $i < $n; $i++) {
        $from = $tour[$i];
        $to = $tour[$i + 1];
        if ($from < 0 || $from >= $n || $to < 0 || $to >= $n || isset($seen[$from])) {
            return false;
        }
        $seen[$from] = true;
        if ($matrix[$from][$to] < 0) {
            return false;
        }
        $total += $matrix[$from][$to];
    }
    return $total <= $limit;
}

$matrix = [[0, 10, 15, 20], [10, 0, 35, 25], [15, 35, 0, 30], [20, 25, 30, 0]];
$rows = [
    [(int) verifyTour($matrix, [0, 1, 3, 2, 0], 80)],
    [(int) verifyTour($matrix, [0, 1, 3, 2, 0], 79)],
    [(int) verifyTour($matrix, [0, 1, 0, 2, 0], 80)],
];
$output = implode("\n", array_map(fn($row) => implode(',', $row), $rows));
echo $output . "\n";
if ($output !== "1\n0\n0") {
    throw new RuntimeException('Unexpected result');
}
