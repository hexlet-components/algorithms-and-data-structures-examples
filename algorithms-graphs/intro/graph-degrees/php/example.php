<?php

declare(strict_types=1);

$graph = [[1, 2], [3], [3], []];
$degrees = array_map(fn(array $neighbours): int => count($neighbours), $graph);
$rows = [[count($graph), array_sum($degrees)], $degrees];
$output = implode("\n", array_map(fn(array $row): string => implode(',', $row), $rows));
echo $output . "\n";
if ($output !== "4,4\n2,1,1,0") {
    throw new RuntimeException('Unexpected result');
}
