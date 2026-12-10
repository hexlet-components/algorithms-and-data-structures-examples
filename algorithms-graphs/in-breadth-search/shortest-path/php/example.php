<?php

declare(strict_types=1);

function shortestPath(array $graph, int $start, int $goal): array
{
    $parent = array_fill(0, count($graph), -1);
    $queue = [$start];
    $parent[$start] = $start;
    for ($head = 0; $head < count($queue); $head++) {
        $vertex = $queue[$head];
        $neighbours = $graph[$vertex];
        assert(is_array($neighbours));
        foreach ($neighbours as $next) {
            if ($parent[$next] !== -1) {
                continue;
            }
            $parent[$next] = $vertex;
            $queue[] = $next;
        }
    }
    if ($parent[$goal] === -1) {
        return [];
    }
    $path = [$goal];
    while ($path[count($path) - 1] !== $start) {
        $path[] = $parent[$path[count($path) - 1]];
    }
    return array_reverse($path);
}

$graph = [[1, 2], [3], [3], [], []];
$rows = [shortestPath($graph, 0, 3), [count(shortestPath($graph, 0, 4))], shortestPath($graph, 2, 2)];
$output = implode("\n", array_map(fn(array $row): string => implode(',', $row), $rows));
echo $output . "\n";
if ($output !== "0,1,3\n0\n2") {
    throw new RuntimeException('Unexpected result');
}
