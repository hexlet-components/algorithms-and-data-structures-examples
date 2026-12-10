<?php

declare(strict_types=1);

function balanced(string $text): bool
{
    $stack = [];
    /** @var non-empty-string $opening */
    $opening = '([{';
    $closing = ')]}';
    foreach (str_split($text) as $character) {
        if (str_contains($opening, $character)) {
            $stack[] = $character;
        } else {
            $index = strpos($closing, $character);
            if ($index === false || $stack === [] || array_pop($stack) !== $opening[$index]) {
                return false;
            }
        }
    }
    return $stack === [];
}

$lines = [];
foreach (['([])', '([)]', '(', ''] as $text) {
    $lines[] = balanced($text) ? '1' : '0';
}
echo implode("\n", $lines) . "\n";
