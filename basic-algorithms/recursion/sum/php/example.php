<?php

declare(strict_types=1);

function sum(int $n): int
{
    if ($n === 1) {
        return 1;
    }

    return $n + sum($n - 1);
}

echo sum(100), "\n"; //  5050
