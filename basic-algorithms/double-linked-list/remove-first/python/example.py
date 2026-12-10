from __future__ import annotations


class DemoNode:
    def __init__(self, value: int, previous: "DemoNode | None" = None) -> None:
        self.value = value
        self.previous = previous
        self.next: DemoNode | None = None


class DemoList:
    def __init__(self) -> None:
        self.head: DemoNode | None = None
        self.tail: DemoNode | None = None

    def remove_first(self) -> int:
        if self.head is None:
            return -1
        removed = self.head
        self.head = removed.next
        if self.head is None:
            self.tail = None
        else:
            self.head.previous = None
        removed.next = None
        return removed.value


lines: list[str] = []
items = DemoList()
items.head = DemoNode(10)
items.tail = DemoNode(20, items.head)
items.head.next = items.tail
lines.append(str(items.remove_first()))
assert items.head is not None and items.tail is not None
lines.append(f"{items.head.value} {items.tail.value}")
assert items.head.previous is None
lines.extend([str(items.remove_first()), str(items.remove_first())])
lines.append("empty" if items.head is None and items.tail is None else "broken")
print("\n".join(lines))
