from __future__ import annotations


class DemoEntry:
    def __init__(
        self, key: int, value: str, next_node: "DemoEntry | None" = None
    ) -> None:
        self.key = key
        self.value = value
        self.next = next_node


def lookup(buckets: list[DemoEntry | None], key: int) -> str:
    current = buckets[key % len(buckets)]
    while current is not None:
        if current.key == key:
            return current.value
        current = current.next
    return "none"


lines: list[str] = []
buckets: list[DemoEntry | None] = [None] * 4
buckets[1] = DemoEntry(1, "one", DemoEntry(5, "five", DemoEntry(9, "nine")))
for key in [5, 13, 2]:
    lines.append(lookup(buckets, key))
print("\n".join(lines))
