<?php

declare(strict_types=1);

$capitals = new SplFixedArray(100);

$capitals[intdiv(881, 20)] = 'Вена';
$capitals[intdiv(1237, 20)] = 'Берлин';
$capitals[intdiv(1323, 20)] = 'Вильнюс';
$capitals[intdiv(1614, 20)] = 'Тирана';
$capitals[intdiv(1167, 20)] = 'Копенгаген';
$capitals[intdiv(963, 20)] = 'Люксембург';
$capitals[intdiv(1067, 20)] = 'Минск';
$capitals[intdiv(1191, 20)] = 'Дублин';
$capitals[intdiv(1275, 20)] = 'Амстердам';
$capitals[intdiv(752, 20)] = 'Ватикан';
$capitals[intdiv(1786, 20)] = 'Рейкьявик';
$capitals[intdiv(1200, 20)] = 'Варшава';
$capitals[intdiv(1872, 20)] = 'Будапешт';
$capitals[intdiv(856, 20)] = 'Мадрид';
$capitals[intdiv(1147, 20)] = 'Москва';

/**
 * @param SplFixedArray<string> $capitals
 */
function getCity(int $year, SplFixedArray $capitals): string
{
    return $capitals[intdiv($year, 20)];
}

echo getCity(1191, $capitals), "\n"; // Дублин
