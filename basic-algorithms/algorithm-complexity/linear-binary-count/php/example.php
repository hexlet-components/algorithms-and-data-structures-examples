<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function linearCount(array $items, int $target): int
{
    $checks = 0;
    foreach ($items as $value) {
        $checks++;
        if ($value === $target) {
            break;
        }
    }
    return $checks;
}

/**
 * @param list<int> $items
 */
function binaryCount(array $items, int $target): int
{
    $first = 0;
    $last = count($items) - 1;
    $checks = 0;
    while ($first <= $last) {
        $middle = $first + intdiv($last - $first, 2);
        $checks++;
        if ($items[$middle] === $target) {
            break;
        }
        if ($items[$middle] < $target) {
            $first = $middle + 1;
        } else {
            $last = $middle - 1;
        }
    }
    return $checks;
}

$lines = [];
foreach ([8, 16, 32] as $size) {
    $items = range(0, $size - 1);
    $lines[] = "$size " . linearCount($items, $size) . ' ' . binaryCount($items, $size);
}
echo implode("\n", $lines) . "\n";
