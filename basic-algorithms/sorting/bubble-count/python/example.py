from __future__ import annotations


def bubble_count(items: list[int]) -> int:
    comparisons = 0
    for end in range(len(items) - 1, 0, -1):
        swapped = False
        for i in range(end):
            comparisons += 1
            if items[i] > items[i + 1]:
                items[i], items[i + 1] = items[i + 1], items[i]
                swapped = True
        if not swapped:
            break
    return comparisons


lines: list[str] = []
for items in [[1, 2, 3, 4], [4, 3, 2, 1], [2, 1, 2, 1]]:
    lines.append(str(bubble_count(items)))
print("\n".join(lines))
