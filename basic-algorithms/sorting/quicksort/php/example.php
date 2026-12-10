<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function partition(array &$items, int $left, int $right, int $pivot): int
{
    while (true) {
        while ($items[$left] < $pivot) {
            $left += 1;
        }

        while ($items[$right] > $pivot) {
            $right -= 1;
        }

        if ($left >= $right) {
            return $right + 1;
        }

        $temporary = $items[$left];
        $items[$left] = $items[$right];
        $items[$right] = $temporary;

        $left += 1;
        $right -= 1;
    }
}

/**
 * @param list<int> $items
 */
function mySort(array &$items, int $left, int $right): void
{
    $length = $right - $left + 1;

    if ($length < 2) {
        return;
    }

    $pivot = $items[$left];

    $splitIndex = partition($items, $left, $right, $pivot);
    mySort($items, $left, $splitIndex - 1);
    mySort($items, $splitIndex, $right);
}

/**
 * @param list<int> $items
 */
function quicksort(array &$items): void
{
    mySort($items, 0, count($items) - 1);
}

$items = [57, 10, 52, 43, 55, 93, 34, 24, 99];
quicksort($items);
echo '[' . implode(', ', $items) . "]\n"; // => [ 10, 24, 34, 43, 52, 55, 57, 93, 99 ]
