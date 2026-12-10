from typing import Any


def backpack(valuables: list[dict], max_weight: float) -> dict:
    seen = []
    result: dict[str, Any] = {"names": [], "sum_price": 0.0, "sum_weight": 0}

    def bruteforce(sum_price: float, sum_weight: float) -> None:
        is_leaf = True

        for val in valuables:
            if val in seen:
                continue

            if val["weight"] + sum_weight > max_weight:
                continue

            is_leaf = False
            seen.append(val)
            bruteforce(sum_price + val["price"], sum_weight + val["weight"])
            seen.remove(val)

        if is_leaf and sum_price >= result["sum_price"]:
            result["sum_price"] = sum_price
            result["sum_weight"] = sum_weight
            result["names"] = [val["name"] for val in seen]

    bruteforce(0.0, 0.0)

    return result


valuables = [
    {"name": "Корона", "weight": 1.5, "price": 150000},
    {"name": "Кувшинчик", "weight": 4, "price": 60000},
    {"name": "Кувшин", "weight": 8, "price": 80000},
    {"name": "Шкатулка", "weight": 2, "price": 40000},
    {"name": "Сундучок", "weight": 8, "price": 90000},
    {"name": "Сундук", "weight": 12, "price": 120000},
    {"name": "Диадема", "weight": 1.2, "price": 70000},
    {"name": "Горшок с монетами", "weight": 3, "price": 40000},
    {"name": "Сабля", "weight": 8, "price": 90000},
    {"name": "Скипетр", "weight": 6, "price": 30000},
]

decision = backpack(valuables, 20)
print(",".join(decision["names"]))
print(int(decision["sum_price"]))
print(decision["sum_weight"])
# {
#     'names': [
#         'Сабля',
#         'Горшок с монетами',
#         'Диадема',
#         'Шкатулка',
#         'Кувшинчик',
#         'Корона'
#     ],
#     'sum_price': 450000,
#     'sum_weight': 19.7
# }
