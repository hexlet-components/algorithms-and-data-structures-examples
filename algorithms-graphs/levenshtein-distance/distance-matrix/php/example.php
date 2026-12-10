<?php

declare(strict_types=1);

function levenstein(string $word1, string $word2): int
{
    $length1 = mb_strlen($word1);
    $length2 = mb_strlen($word2);

    $matrix = [];
    $matrix[0] = range(0, $length2);

    for ($i = 1; $i <= $length1; $i++) {
        $matrix[$i] = array_fill(0, $length2 + 1, 0);
        $matrix[$i][0] = $i;
    }

    for ($i = 1; $i <= $length1; $i++) {
        for ($j = 1; $j <= $length2; $j++) {
            $ins = 1 + $matrix[$i][$j - 1];
            $del = 1 + $matrix[$i - 1][$j];
            $sub = $matrix[$i - 1][$j - 1];

            if (mb_substr($word1, $i - 1, 1) !== mb_substr($word2, $j - 1, 1)) {
                $sub += 1;
            }

            $matrix[$i][$j] = min($ins, $del, $sub);
        }
    }

    return $matrix[$length1][$length2];
}

echo levenstein('вход', 'вдох') . "\n"; // 2
echo levenstein('ввход', 'выдох') . "\n"; // 3
echo levenstein('муха', 'слон') . "\n"; // 4
