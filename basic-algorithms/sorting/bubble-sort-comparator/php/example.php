<?php

declare(strict_types=1);

/** @var list<array{name: string, price: int, rating: float}> $products */
$products = [
    ['name' => 'Телевизор', 'price' => 100000, 'rating' => 9.1],
    ['name' => 'Холодильник', 'price' => 20000, 'rating' => 8.3],
    ['name' => 'Пылесос', 'price' => 14000, 'rating' => 7.5],
    ['name' => 'Стиральная машина', 'price' => 30000, 'rating' => 9.2],
    ['name' => 'Миелофон', 'price' => 200000, 'rating' => 8.7],
    ['name' => 'Микроволновка', 'price' => 7000, 'rating' => 8.2],
    ['name' => 'Проигрыватель', 'price' => 20000, 'rating' => 9.0],
    ['name' => 'Посудомоечная машина', 'price' => 80000, 'rating' => 7.8],
    ['name' => 'Мультиварка', 'price' => 5000, 'rating' => 7.1],
];

/**
 * @param array{name: string, price: int, rating: float} $item1
 * @param array{name: string, price: int, rating: float} $item2
 */
function compareByPrice(array $item1, array $item2): int
{
    if ($item1['price'] < $item2['price']) {
        return -1;
    } elseif ($item1['price'] == $item2['price']) {
        return 0;
    } else {
        return 1;
    }
}

/**
 * @param array{name: string, price: int, rating: float} $item1
 * @param array{name: string, price: int, rating: float} $item2
 */
function compareByRating(array $item1, array $item2): int
{
    if ($item1['rating'] < $item2['rating']) {
        return -1;
    } elseif ($item1['rating'] == $item2['rating']) {
        return 0;
    } else {
        return 1;
    }
}

/**
 * @param list<array{name: string, price: int, rating: float}> $items
 * @param callable(array{name: string, price: int, rating: float}, array{name: string, price: int, rating: float}): int $comparator
 */
function bubbleSort(array &$items, callable $comparator): void
{
    for ($limit = count($items) - 1; $limit > 0; $limit -= 1) {
        for ($i = 0; $i < $limit; $i += 1) {
            if ($comparator($items[$i], $items[$i + 1]) > 0) {
                $temporary = $items[$i];
                $items[$i] = $items[$i + 1];
                $items[$i + 1] = $temporary;
            }
        }
    }
}

bubbleSort($products, 'compareByPrice');
echo implode(', ', array_column($products, 'name')) . "\n";

bubbleSort($products, 'compareByRating');
echo implode(', ', array_column($products, 'name')) . "\n";
