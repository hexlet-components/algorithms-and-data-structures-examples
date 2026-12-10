<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 *
 * @return list<int>
 */
function removeDuplicates(array $items): array
{
    // множества как типа в php нет, его роль играет массив с ключами-значениями
    $visited = [];
    for ($i = 0; $i < count($items); $i++) {
        if (isset($visited[$items[$i]])) {
            array_splice($items, $i, 1);
            $i--;
        } else {
            $visited[$items[$i]] = true;
        }
    }

    return $items;
}

$items = [3, 1, 3, 2, 1, 3, 4, 2];
echo implode(' ', removeDuplicates($items)), "\n";
