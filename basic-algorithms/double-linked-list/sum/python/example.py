def sum(items: list[int]) -> int:
    result = 0
    for item in items:
        result = result + item

    return result


print(sum([1, 2, 3, 4]))  # => 10
