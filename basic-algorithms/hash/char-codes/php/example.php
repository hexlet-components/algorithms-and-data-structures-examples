<?php

declare(strict_types=1);

$capital = 'Мадрид';
for ($i = 0; $i < mb_strlen($capital); $i += 1) {
    echo mb_ord(mb_substr($capital, $i, 1)), "\n";
}

// => 1052
// => 1072
// => 1076
// => 1088
// => 1080
// => 1076
