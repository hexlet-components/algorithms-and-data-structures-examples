def selection_sort(items: list[int]) -> None:
    for i in range(len(items) - 1):
        index_min = i
        for j in range(i + 1, len(items)):
            if items[j] < items[index_min]:
                index_min = j
        items[i], items[index_min] = items[index_min], items[i]


items = [2, 3, 4, 3, 1, 2, 4, 5, 1, 2]
selection_sort(items)
print(items)
