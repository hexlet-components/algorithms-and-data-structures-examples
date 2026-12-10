from __future__ import annotations


def trace_search(items: list[str], target: str, trace: list[str]) -> int:
    first, last = 0, len(items) - 1
    while first <= last:
        middle = first + (last - first) // 2
        trace.append(f"{first} {last} {middle} {items[middle]}")
        if items[middle] == target:
            return middle
        if items[middle] < target:
            first = middle + 1
        else:
            last = middle - 1
    return -1


lines: list[str] = []
items = ["ant", "bee", "cat", "dog", "fox"]
lines.append(str(trace_search(items, "dog", lines)))
lines.append(str(trace_search(items, "cow", lines)))
lines.append(str(trace_search([], "dog", lines)))
print("\n".join(lines))
