def sum(items: list[int]) -> int:
    result = 0

    for i in range(len(items)):
        result += items[i]

    return result


print(sum([1, 2, 3, 4]))  # 10
