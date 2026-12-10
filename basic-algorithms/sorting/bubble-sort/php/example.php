<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function bubbleSort(array &$items): void
{
    for ($limit = count($items) - 1; $limit > 0; $limit -= 1) {
        for ($i = 0; $i < $limit; $i += 1) {
            if ($items[$i] > $items[$i + 1]) {
                $temporary = $items[$i];
                $items[$i] = $items[$i + 1];
                $items[$i + 1] = $temporary;
            }
        }
    }
}

$items = [2, 3, 4, 3, 1, 2, 4, 5, 1, 2];
bubbleSort($items);
echo '[' . implode(', ', $items) . "]\n"; // => [1, 1, 2, 2, 2, 3, 3, 4, 4, 5]
