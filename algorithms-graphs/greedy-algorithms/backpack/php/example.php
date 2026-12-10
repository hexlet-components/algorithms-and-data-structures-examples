<?php

declare(strict_types=1);

function backpack(array $valuables, int|float $maxWeight): array
{
    $seen = [];
    $result = ['names' => [], 'sumPrice' => 0.0, 'sumWeight' => 0];

    $bruteforce = function (int|float $sumPrice, int|float $sumWeight) use (
        &$bruteforce,
        &$seen,
        &$result,
        $valuables,
        $maxWeight,
    ): void {
        $isLeaf = true;

        foreach ($valuables as $val) {
            if (in_array($val, $seen, true)) {
                continue;
            }

            if ($maxWeight < ($val['weight'] + $sumWeight)) {
                continue;
            }

            $isLeaf = false;
            $seen[] = $val;
            $bruteforce($sumPrice + $val['price'], $sumWeight + $val['weight']);
            array_pop($seen);
        }

        if ($isLeaf && $sumPrice >= $result['sumPrice']) {
            $result['sumPrice'] = $sumPrice;
            $result['sumWeight'] = $sumWeight;
            $result['names'] = array_column($seen, 'name');
        }
    };

    $bruteforce(0.0, 0.0);

    return $result;
}

$valuables = [
    ['name' => 'Корона', 'weight' => 1.5, 'price' => 150000],
    ['name' => 'Кувшинчик', 'weight' => 4, 'price' => 60000],
    ['name' => 'Кувшин', 'weight' => 8, 'price' => 80000],
    ['name' => 'Шкатулка', 'weight' => 2, 'price' => 40000],
    ['name' => 'Сундучок', 'weight' => 8, 'price' => 90000],
    ['name' => 'Сундук', 'weight' => 12, 'price' => 120000],
    ['name' => 'Диадема', 'weight' => 1.2, 'price' => 70000],
    ['name' => 'Горшок с монетами', 'weight' => 3, 'price' => 40000],
    ['name' => 'Сабля', 'weight' => 8, 'price' => 90000],
    ['name' => 'Скипетр', 'weight' => 6, 'price' => 30000],
];

$decision = backpack($valuables, 20);
echo implode(',', $decision['names']) . "\n";
echo $decision['sumPrice'] . "\n";
echo $decision['sumWeight'] . "\n";

// [
//     'names' => [
//         'Сабля',
//         'Горшок с монетами',
//         'Диадема',
//         'Шкатулка',
//         'Кувшинчик',
//         'Корона'
//     ],
//     'sumPrice' => 450000,
//     'sumWeight' => 19.7
// ]
