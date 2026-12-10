stop_words = [
    "а",
    "без",
    "ближе",
    "браво",
    "бы",
    "вам",
    "вас",
    "весь",
    "во",
    "все",
    "всего",
    "вы",
]


def is_stop_word(stop_words: list[str], candidate: str) -> bool:
    # индекс первого элемента области поиска
    first = 0
    # индекс последнего элемента области поиска
    last = len(stop_words) - 1

    while first <= last:
        # индекс среднего элемента области поиска
        middle = (first + last) // 2

        if candidate == stop_words[middle]:
            # если нашли слово-кандидат, поиск завершается удачно
            return True

        if candidate < stop_words[middle]:
            # если кандидат меньше, отбрасываем правую половину
            last = middle - 1
        else:
            # если кандидат больше, отбрасываем левую половину
            first = middle + 1

    return False


print(str(is_stop_word(stop_words, "вас")).lower())
print(str(is_stop_word(stop_words, "привет")).lower())
