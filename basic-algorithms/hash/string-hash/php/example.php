<?php

declare(strict_types=1);

// имя hash занято встроенной функцией php, поэтому функция названа иначе
function stringHash(string $s): int
{
    $k = 65537;
    $m = 2 ** 20;

    $result = 0;
    $power = 1;
    for ($i = 0; $i < mb_strlen($s); $i += 1) {
        $result = ($result + ($power * mb_ord(mb_substr($s, $i, 1)))) % $m;
        $power = ($power * $k) % $m;
    }

    return $result;
}

echo stringHash('Мадрид'), "\n"; // 792876
echo stringHash('Москва'), "\n"; // 399671
echo stringHash('Минск'), "\n"; // 857356
