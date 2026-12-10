<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function binarySearch(array $items, int $value): int
{
    $left = 0;
    $right = count($items) - 1;

    while ($left <= $right) {
        $middle = intdiv($left + $right, 2);

        if ($value === $items[$middle]) {
            return $middle;
        }

        if ($value < $items[$middle]) {
            $right = $middle - 1;
        } else {
            $left = $middle + 1;
        }
    }

    return -1;
}

$items = [-3, -1, 1, 3, 5, 7, 9, 11];
echo binarySearch($items, 100) . PHP_EOL; // => -1
echo binarySearch($items, -1) . PHP_EOL; // => 1
echo binarySearch($items, 7) . PHP_EOL; // => 5
