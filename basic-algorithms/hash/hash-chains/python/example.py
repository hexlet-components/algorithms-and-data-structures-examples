from LinkedList import LinkedList

capitals: list[LinkedList[dict[str, int | str]] | None] = [None for _ in range(100)]


def set_capital(year: int, city: str) -> None:
    index = year % len(capitals)

    bucket = capitals[index]
    if bucket is None:
        bucket = LinkedList()
        capitals[index] = bucket

    bucket.append({"key": year, "value": city})


def get_capital(year: int) -> int | str | None:
    index = year % len(capitals)

    bucket = capitals[index]
    if bucket is None:
        return None

    node = bucket.head
    while node is not None:
        pair = node.value
        if pair["key"] == year:
            return pair["value"]
        node = node.next

    return None


set_capital(881, "Вена")
set_capital(1237, "Берлин")
set_capital(1323, "Вильнюс")
set_capital(1614, "Тирана")
set_capital(1167, "Копенгаген")
set_capital(963, "Люксембург")
set_capital(1067, "Минск")
set_capital(1191, "Дублин")
set_capital(1275, "Амстердам")
set_capital(752, "Ватикан")
set_capital(1786, "Рейкьявик")
set_capital(1200, "Варшава")
set_capital(1872, "Будапешт")
set_capital(856, "Мадрид")
set_capital(1147, "Москва")
print(get_capital(1167))  # Копенгаген
print(get_capital(1067))  # Минск
print(get_capital(1191))  # Дублин
print(get_capital(1999) or "none")  # none
