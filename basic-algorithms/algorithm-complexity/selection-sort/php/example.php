<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function selectionSort(array &$items): void
{
    for ($i = 0; $i < (count($items) - 1); $i++) {
        $indexMin = $i;
        for ($j = $i + 1; $j < count($items); $j++) {
            if ($items[$j] < $items[$indexMin]) {
                $indexMin = $j;
            }
        }

        $t = $items[$i];
        $items[$i] = $items[$indexMin];
        $items[$indexMin] = $t;
    }
}

$items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28];
selectionSort($items);
echo implode(' ', $items), "\n";
