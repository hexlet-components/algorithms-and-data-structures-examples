<?php

declare(strict_types=1);

$stopWords = ['ее', 'на', 'по', 'со', 'же', 'браво', 'всего', 'я', 'итого'];

function isStopWord(array $stopWords, string $candidate): bool
{
    foreach ($stopWords as $word) {
        if ($word === $candidate) {
            return true;
        }
    }

    return false;
}

echo var_export(isStopWord($stopWords, 'итого'), true), "\n";
echo var_export(isStopWord($stopWords, 'привет'), true), "\n";
