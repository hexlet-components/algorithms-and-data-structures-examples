<?php

declare(strict_types=1);

function fastDistance(string $word1, string $word2): int
{
    $length1 = mb_strlen($word1);
    $length2 = mb_strlen($word2);
    $cache = [];

    $recursive = function (int $index1, int $index2) use (
        &$recursive,
        &$cache,
        $word1,
        $word2,
        $length1,
        $length2,
    ): int {
        if ($index1 === $length1 && $index2 === $length2) {
            return 0;
        }

        $key = "$index1:$index2";

        if (isset($cache[$key])) {
            return $cache[$key];
        }

        $subDistances = [];

        if ($index1 < $length1 && $index2 < $length2) {
            if (mb_substr($word1, $index1, 1) === mb_substr($word2, $index2, 1)) {
                $subDistances[] = $recursive($index1 + 1, $index2 + 1);
            } else {
                $subDistances[] = 1 + $recursive($index1 + 1, $index2 + 1);
            }
        }

        if ($index1 < $length1) {
            $subDistances[] = 1 + $recursive($index1 + 1, $index2);
        }

        if ($index2 < $length2) {
            $subDistances[] = 1 + $recursive($index1, $index2 + 1);
        }

        $cache[$key] = min($subDistances);

        return $cache[$key];
    };

    return $recursive(0, 0);
}

echo fastDistance('вход', 'вдох') . "\n"; // 2
echo fastDistance('ввход', 'выдох') . "\n"; // 3
echo fastDistance('муха', 'слон') . "\n"; // 4
