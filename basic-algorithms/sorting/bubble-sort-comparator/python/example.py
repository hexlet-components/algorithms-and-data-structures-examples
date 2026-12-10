from collections.abc import Callable
from typing import Any

products: list[dict[str, Any]] = [
    {"name": "Телевизор", "price": 100000, "rating": 9.1},
    {"name": "Холодильник", "price": 20000, "rating": 8.3},
    {"name": "Пылесос", "price": 14000, "rating": 7.5},
    {"name": "Стиральная машина", "price": 30000, "rating": 9.2},
    {"name": "Миелофон", "price": 200000, "rating": 8.7},
    {"name": "Микроволновка", "price": 7000, "rating": 8.2},
    {"name": "Проигрыватель", "price": 20000, "rating": 9.0},
    {"name": "Посудомоечная машина", "price": 80000, "rating": 7.8},
    {"name": "Мультиварка", "price": 5000, "rating": 7.1},
]


def compare_by_price(item1: dict[str, Any], item2: dict[str, Any]) -> int:
    if item1["price"] < item2["price"]:
        return -1
    elif item1["price"] == item2["price"]:
        return 0
    else:
        return 1


def compare_by_rating(item1: dict[str, Any], item2: dict[str, Any]) -> int:
    if item1["rating"] < item2["rating"]:
        return -1
    elif item1["rating"] == item2["rating"]:
        return 0
    else:
        return 1


def bubble_sort(
    items: list, comparator: Callable[[dict[str, Any], dict[str, Any]], int]
) -> None:
    for limit in range(len(items) - 1, 0, -1):
        for i in range(limit):
            if comparator(items[i], items[i + 1]) > 0:
                items[i], items[i + 1] = items[i + 1], items[i]


bubble_sort(products, compare_by_price)
print(", ".join(product["name"] for product in products))

bubble_sort(products, compare_by_rating)
print(", ".join(product["name"] for product in products))
