<?php

declare(strict_types=1);

function distance(string $word1, string $word2): int
{
    $length1 = mb_strlen($word1);
    $length2 = mb_strlen($word2);

    $recursive = function (int $index1, int $index2) use (&$recursive, $word1, $word2, $length1, $length2): int {
        if ($index1 === $length1 && $index2 === $length2) {
            return 0;
        }

        $subDistances = [];

        // Комментарии с вопросом — это конструкции с `if`
        // Алгоритм проверяет, можно ли сделать замену, вставку или удаление
        // Если можно, то код выполняется

        // Замена?
        if ($index1 < $length1 && $index2 < $length2) {
            if (mb_substr($word1, $index1, 1) === mb_substr($word2, $index2, 1)) {
                $subDistances[] = $recursive($index1 + 1, $index2 + 1);
            } else {
                $subDistances[] = 1 + $recursive($index1 + 1, $index2 + 1);
            }
        }

        // Удаление?
        if ($index1 < $length1) {
            $subDistances[] = 1 + $recursive($index1 + 1, $index2);
        }

        // Вставка?
        if ($index2 < $length2) {
            $subDistances[] = 1 + $recursive($index1, $index2 + 1);
        }

        return min($subDistances);
    };

    return $recursive(0, 0);
}

echo distance('вход', 'вдох') . "\n"; // 2
echo distance('ввход', 'выдох') . "\n"; // 3
echo distance('муха', 'слон') . "\n"; // 4
