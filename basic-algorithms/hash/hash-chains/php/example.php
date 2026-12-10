<?php

declare(strict_types=1);

require_once __DIR__ . '/LinkedList.php';

/** @var list<?LinkedList> $capitals */
$capitals = array_fill(0, 100, null);

/**
 * @param list<?LinkedList> $capitals
 */
function setCapital(int $year, string $city, array &$capitals): void
{
    $index = $year % count($capitals);
    if (!isset($capitals[$index])) {
        $capitals[$index] = new LinkedList();
    }

    $capitals[$index]->append(['key' => $year, 'value' => $city]);
}

/**
 * @param list<?LinkedList> $capitals
 */
function getCapital(array $capitals, int $year): ?string
{
    $index = $year % count($capitals);
    if (!isset($capitals[$index])) {
        return null;
    }

    for ($node = $capitals[$index]->head; $node !== null; $node = $node->next) {
        /** @var array{key: int, value: string} $pair */
        $pair = $node->value;
        if ($pair['key'] === $year) {
            return $pair['value'];
        }
    }

    return null;
}

setCapital(881, 'Вена', $capitals);
setCapital(1237, 'Берлин', $capitals);
setCapital(1323, 'Вильнюс', $capitals);
setCapital(1614, 'Тирана', $capitals);
setCapital(1167, 'Копенгаген', $capitals);
setCapital(963, 'Люксембург', $capitals);
setCapital(1067, 'Минск', $capitals);
setCapital(1191, 'Дублин', $capitals);
setCapital(1275, 'Амстердам', $capitals);
setCapital(752, 'Ватикан', $capitals);
setCapital(1786, 'Рейкьявик', $capitals);
setCapital(1200, 'Варшава', $capitals);
setCapital(1872, 'Будапешт', $capitals);
setCapital(856, 'Мадрид', $capitals);
setCapital(1147, 'Москва', $capitals);
echo getCapital($capitals, 1167), "\n"; // Копенгаген
echo getCapital($capitals, 1067), "\n"; // Минск
echo getCapital($capitals, 1191), "\n"; // Дублин
echo getCapital($capitals, 1999) ?? 'none', "\n"; // none
