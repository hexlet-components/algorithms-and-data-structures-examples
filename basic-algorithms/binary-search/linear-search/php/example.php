<?php

$stopWords = ['ее', 'на', 'по', 'со', 'же', 'браво', 'всего', 'я', 'итого'];

function isStopWord($stopWords, $candidate)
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
