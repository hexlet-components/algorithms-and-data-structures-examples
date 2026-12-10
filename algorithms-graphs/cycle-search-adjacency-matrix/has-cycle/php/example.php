<?php

declare(strict_types=1);

function hasCycle(array $graph): bool
{
    $state = array_fill(0, count($graph), 0);
    $visit = function (int $vertex) use (&$visit, &$state, $graph): bool {
        if ($state[$vertex] === 1) {
            return true;
        }
        if ($state[$vertex] === 2) {
            return false;
        }
        $state[$vertex] = 1;
        foreach ($graph[$vertex] as $next) {
            if ($visit($next)) {
                return true;
            }
        }
        $state[$vertex] = 2;
        return false;
    };
    foreach ($graph as $vertex => $_) {
        if ($state[$vertex] === 0 && $visit($vertex)) {
            return true;
        }
    }
    return false;
}

$rows = [[(int) hasCycle([[1, 2], [3], [3], []])], [(int) hasCycle([[1, 2], [3], [3], [0]])]];
$output = implode("\n", array_map(fn($row) => implode(',', $row), $rows));
echo $output . "\n";
if ($output !== "0\n1") {
    throw new RuntimeException('Unexpected result');
}
