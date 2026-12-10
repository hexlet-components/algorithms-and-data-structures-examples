<?php

declare(strict_types=1);

function maximum(array $values): int
{
    $best = $values[0];
    foreach ($values as $value) {
        if ($value > $best) {
            $best = $value;
        }
    }
    return $best;
}

echo maximum([47, 19, 82, 35]) . "\n";
