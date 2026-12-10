def get_average(items: list[int]) -> float:
    sum = 0

    for i in range(len(items)):
        sum = sum + items[i]

    return sum / len(items)


items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28]
print(get_average(items))  # 54.3
