<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function quickSort(array &$items): void
{
    /** @param list<int> $items */
    $partition = function (array &$items, int $left, int $right, int $pivot): int {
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

            $t = $items[$left];
            $items[$left] = $items[$right];
            $items[$right] = $t;

            $left += 1;
            $right -= 1;
        }
    };

    /** @param list<int> $items */
    $quickSort = function (array &$items, int $left, int $right) use ($partition, &$quickSort): void {
        $length = $right - $left + 1;
        if ($length < 2) {
            return;
        }

        $pivot = $items[$left];

        $splitIndex = $partition($items, $left, $right, $pivot);

        $quickSort($items, $left, $splitIndex - 1);
        $quickSort($items, $splitIndex, $right);
    };

    $quickSort($items, 0, count($items) - 1);
}

$items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28];
quickSort($items);
echo implode(' ', $items), "\n";
