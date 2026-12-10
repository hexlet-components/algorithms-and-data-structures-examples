<?php

declare(strict_types=1);

function dfsOrder(array $graph, int $start): array
{
    $stack = [$start];
    $seen = [];
    $order = [];
    while ($stack) {
        $vertex = array_pop($stack);
        if (isset($seen[$vertex])) {
            continue;
        }
        $seen[$vertex] = true;
        $order[] = $vertex;
        foreach (array_reverse($graph[$vertex]) as $next) {
            $stack[] = $next;
        }
    }
    return $order;
}

$graph = [[1, 2], [2], [0], []];
$rows = [dfsOrder($graph, 0), dfsOrder($graph, 3)];
$output = implode("\n", array_map(fn(array $row): string => implode(',', $row), $rows));
echo $output . "\n";
if ($output !== "0,1,2\n3") {
    throw new RuntimeException('Unexpected result');
}
