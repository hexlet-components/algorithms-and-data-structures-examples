from LinkedList import LinkedList

capitals = [None for _ in range(100)]


def set_capital(year, city):
    index = year % len(capitals)

    if capitals[index] is None:
        capitals[index] = LinkedList()

    capitals[index].append({"key": year, "value": city})


def get_capital(year):
    index = year % len(capitals)

    if capitals[index] is None:
        return None

    node = capitals[index].head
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
