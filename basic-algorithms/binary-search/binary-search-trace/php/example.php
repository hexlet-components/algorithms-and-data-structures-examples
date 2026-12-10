<?php

declare(strict_types=1);

/**
 * @param list<string> $items
 * @param list<string> $trace
 */
function traceSearch(array $items, string $target, array &$trace): int
{
    $first = 0;
    $last = count($items) - 1;
    while ($first <= $last) {
        $middle = $first + intdiv($last - $first, 2);
        $trace[] = "$first $last $middle " . $items[$middle];
        if ($items[$middle] === $target) {
            return $middle;
        }
        if (strcmp($items[$middle], $target) < 0) {
            $first = $middle + 1;
        } else {
            $last = $middle - 1;
        }
    }
    return -1;
}

$lines = [];
$items = ['ant', 'bee', 'cat', 'dog', 'fox'];
$lines[] = (string) traceSearch($items, 'dog', $lines);
$lines[] = (string) traceSearch($items, 'cow', $lines);
$lines[] = (string) traceSearch([], 'dog', $lines);
echo implode("\n", $lines) . "\n";
