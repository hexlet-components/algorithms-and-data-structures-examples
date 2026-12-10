<?php

declare(strict_types=1);

function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }

    for ($i = 2; $i < $n; $i++) {
        if (($n % $i) == 0) {
            return false;
        }
    }

    return true;
}

echo var_export(isPrime(1), true), "\n"; // false
echo var_export(isPrime(2), true), "\n"; // true
echo var_export(isPrime(15), true), "\n"; // false
echo var_export(isPrime(17), true), "\n"; // true
echo var_export(isPrime(97), true), "\n"; // true
