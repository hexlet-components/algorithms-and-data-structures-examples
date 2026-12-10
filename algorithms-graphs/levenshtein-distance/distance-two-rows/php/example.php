<?php

declare(strict_types=1);

function distanceRows(string $source, string $target): int
{
    $previous = range(0, strlen($target));
    for ($i = 1; $i <= strlen($source); $i++) {
        $current = [$i];
        for ($j = 1; $j <= strlen($target); $j++) {
            $replace = $previous[$j - 1] + (int) ($source[$i - 1] !== $target[$j - 1]);
            $current[] = min($previous[$j] + 1, $current[$j - 1] + 1, $replace);
        }
        $previous = $current;
    }
    return $previous[strlen($target)];
}

$rows = [
    [distanceRows('cat', 'cut')],
    [distanceRows('', 'abc')],
    [distanceRows('same', 'same')],
];
$output = implode("\n", array_map(fn($row) => implode(',', $row), $rows));
echo $output . "\n";
if ($output !== "1\n3\n0") {
    throw new RuntimeException('Unexpected result');
}
