<?php

function sum($items)
{
    $result = 0;

    foreach ($items as $item) {
        $result = $result + $item;
    }

    return $result;
}

print_r(sum([1, 2, 3, 4])); // => 10
