<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function binarySearch(array $items, int $value, int $left, int $right): int
{
    if ($left > $right) {
        return -1;
    }

    $middle = intdiv($left + $right, 2);
    if ($value === $items[$middle]) {
        return $middle;
    }

    if ($value < $items[$middle]) {
        return binarySearch($items, $value, $left, $middle - 1);
    }

    return binarySearch($items, $value, $middle + 1, $right);
}

$items = [-3, -1, 1, 3, 5, 7, 9, 11];
echo binarySearch($items, 100, 0, count($items) - 1) . PHP_EOL; // => -1
echo binarySearch($items, -1, 0, count($items) - 1) . PHP_EOL; // => 1
echo binarySearch($items, 7, 0, count($items) - 1) . PHP_EOL; // => 5
