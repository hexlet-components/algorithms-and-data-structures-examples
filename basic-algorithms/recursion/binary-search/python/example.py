def binary_search(items: list[int], value: int) -> int:
    left = 0
    right = len(items) - 1

    while left <= right:
        middle = (left + right) // 2

        if value == items[middle]:
            return middle

        if value < items[middle]:
            right = middle - 1
        else:
            left = middle + 1

    return -1


items = [-3, -1, 1, 3, 5, 7, 9, 11]
print(binary_search(items, 100))  # => -1
print(binary_search(items, -1))  # => 1
print(binary_search(items, 7))  # => 5
