<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function average(array $items): float
{
    $sum = 0;

    for ($i = 0; $i < count($items); $i++) {
        $sum = $sum + $items[$i];
    }

    return $sum / count($items);
}

$items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28];
echo average($items), "\n"; // 54.3
