<?php

declare(strict_types=1);

function hanoi(int $height, int $from, int $to): void
{
    if ($height === 1) {
        print_r("с {$from} на {$to}\n");

        return;
    }

    $temporary = 6 - $from - $to;
    hanoi($height - 1, $from, $temporary);
    print_r("с {$from} на {$to}\n");
    hanoi($height - 1, $temporary, $to);
}

hanoi(4, 1, 2);

// => с 1 на 3
// => с 1 на 2
// => с 3 на 2
// => с 1 на 3
// => с 2 на 1
// => с 2 на 3
// => с 1 на 3
// => с 1 на 2
// => с 3 на 2
// => с 3 на 1
// => с 2 на 1
// => с 3 на 2
// => с 1 на 3
// => с 1 на 2
// => с 3 на 2
