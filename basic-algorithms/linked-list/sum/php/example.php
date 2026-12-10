<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function sum(array $items): int
{
    $result = 0;
    for ($i = 0; $i < count($items); $i++) {
        $result = $result + $items[$i];
    }

    return $result;
}

echo sum([1, 2, 3, 4]), "\n"; // 10
