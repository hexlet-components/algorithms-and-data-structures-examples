<?php

declare(strict_types=1);

const STOP_WORDS = ['а', 'без', 'ближе', 'браво', 'бы', 'вам', 'вас', 'весь', 'во', 'все', 'всего', 'вы'];

function isStopWord(string $candidate): bool
{
    $first = 0;
    $last = count(STOP_WORDS) - 1;

    while ($first <= $last) {
        $middle = floor(($first + $last) / 2);

        if ($candidate === STOP_WORDS[$middle]) {
            return true;
        }

        if ($candidate < STOP_WORDS[$middle]) {
            $last = $middle - 1;
        } else {
            $first = $middle + 1;
        }
    }

    return false;
}

echo var_export(isStopWord('вас'), true), "\n";
echo var_export(isStopWord('привет'), true), "\n";
