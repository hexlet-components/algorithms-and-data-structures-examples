def greedy_value(weights: list[int], values: list[int], capacity: int) -> int:
    total = 0
    for weight, value in zip(weights, values):
        if weight <= capacity:
            capacity -= weight
            total += value
    return total


rows = [[greedy_value([10, 20, 30], [60, 100, 120], 50)], [100 + 120]]
output = "\n".join(",".join(map(str, row)) for row in rows)
print(output)
assert output == "160\n220"
