def maximum(values: list[int]) -> int:
    best = values[0]
    for value in values:
        if value > best:
            best = value
    return best


print(maximum([47, 19, 82, 35]))
