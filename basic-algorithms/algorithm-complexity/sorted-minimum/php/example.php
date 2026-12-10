<?php

declare(strict_types=1);

/**
 * @param list<int> $sortedItems
 */
function sortedMinimum(array $sortedItems): int
{
    return $sortedItems[0];
}

$items = [5, 20, 28, 32, 33, 39, 41, 44, 54, 55, 56, 58, 63, 64, 66, 76, 77, 86, 93, 96];
echo sortedMinimum($items), "\n"; // 5
