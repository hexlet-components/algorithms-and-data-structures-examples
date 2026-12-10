<?php

declare(strict_types=1);

/**
 * @param list<int> $items
 */
function bubbleCount(array &$items): int
{
    $comparisons = 0;
    for ($end = count($items) - 1; $end > 0; $end--) {
        $swapped = false;
        for ($i = 0; $i < $end; $i++) {
            $comparisons++;
            if ($items[$i] > $items[$i + 1]) {
                [$items[$i], $items[$i + 1]] = [$items[$i + 1], $items[$i]];
                $swapped = true;
            }
        }
        if (!$swapped) {
            break;
        }
    }
    return $comparisons;
}

$lines = [];
foreach ([[1, 2, 3, 4], [4, 3, 2, 1], [2, 1, 2, 1]] as $items) {
    $lines[] = (string) bubbleCount($items);
}
echo implode("\n", $lines) . "\n";
