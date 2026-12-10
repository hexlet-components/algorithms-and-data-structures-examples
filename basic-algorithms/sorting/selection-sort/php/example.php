<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function selectionSort(array &$items): void
{
    for ($i = 0; $i < (count($items) - 1); $i += 1) {
        $indexMin = $i;
        for ($j = $i + 1; $j < count($items); $j += 1) {
            if ($items[$j] < $items[$indexMin]) {
                $indexMin = $j;
            }
        }

        $temporary = $items[$i];
        $items[$i] = $items[$indexMin];
        $items[$indexMin] = $temporary;
    }
}

$items = [2, 3, 4, 3, 1, 2, 4, 5, 1, 2];
selectionSort($items);
echo '[' . implode(', ', $items) . "]\n";
