<?php

declare(strict_types=1);

function palindrome(string $string): bool
{
    for ($i = 0; $i < (strlen($string) / 2); $i++) {
        if ($string[$i] != $string[strlen($string) - 1 - $i]) {
            return false;
        }
    }

    return true;
}

echo var_export(palindrome(''), true), "\n"; // true
echo var_export(palindrome('a'), true), "\n"; // true
echo var_export(palindrome('ab'), true), "\n"; // false
echo var_export(palindrome('aha'), true), "\n"; // true
echo var_export(palindrome('abba'), true), "\n"; // true
