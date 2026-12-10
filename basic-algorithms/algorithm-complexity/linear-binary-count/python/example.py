from __future__ import annotations


def linear_count(items: list[int], target: int) -> int:
    checks = 0
    for value in items:
        checks += 1
        if value == target:
            break
    return checks


def binary_count(items: list[int], target: int) -> int:
    first, last = 0, len(items) - 1
    checks = 0
    while first <= last:
        middle = first + (last - first) // 2
        checks += 1
        if items[middle] == target:
            break
        if items[middle] < target:
            first = middle + 1
        else:
            last = middle - 1
    return checks


lines: list[str] = []
for size in [8, 16, 32]:
    items = list(range(size))
    lines.append(f"{size} {linear_count(items, size)} {binary_count(items, size)}")
print("\n".join(lines))
