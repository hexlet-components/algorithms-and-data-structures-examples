<?php

declare(strict_types=1);

/**
 * @param list<string> $trace
 */
function hanoiTrace(int $height, int $start, int $to, array &$trace): void
{
    $trace[] = "enter $height $start $to";
    if ($height === 1) {
        $trace[] = "move $start $to";
    } else {
        $temporary = 6 - $start - $to;
        hanoiTrace($height - 1, $start, $temporary, $trace);
        $trace[] = "move $start $to";
        hanoiTrace($height - 1, $temporary, $to, $trace);
    }
    $trace[] = "leave $height $start $to";
}

$lines = [];
hanoiTrace(2, 1, 2, $lines);
echo implode("\n", $lines) . "\n";
