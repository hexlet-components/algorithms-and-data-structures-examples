def remove_duplicates(items: list[int]) -> None:
    visited = set()
    i = 0
    while i < len(items):
        if items[i] in visited:
            items.pop(i)
            i -= 1
        else:
            visited.add(items[i])
        i += 1


items = [3, 1, 3, 2, 1, 3, 4, 2]
remove_duplicates(items)
print(" ".join(map(str, items)))
