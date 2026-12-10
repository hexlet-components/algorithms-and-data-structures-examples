<?php

declare(strict_types=1);

/**
 * @param iterable<int> $items
 */
function sum(iterable $items): int
{
    $result = 0;

    foreach ($items as $item) {
        $result = $result + $item;
    }

    return $result;
}

print_r(sum([1, 2, 3, 4])); // => 10
