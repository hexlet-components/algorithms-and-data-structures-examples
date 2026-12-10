<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function getMinimum(array $items): int
{
    $minimum = $items[0];

    for ($i = 1; $i < count($items); $i++) {
        if ($minimum > $items[$i]) {
            $minimum = $items[$i];
        }
    }

    return $minimum;
}

$items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28];
echo getMinimum($items), "\n"; // 5
