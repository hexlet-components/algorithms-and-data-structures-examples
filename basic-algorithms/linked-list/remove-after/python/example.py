from __future__ import annotations


class DemoNode:
    def __init__(self, value: int, next_node: "DemoNode | None" = None) -> None:
        self.value = value
        self.next = next_node


def remove_after(previous: DemoNode) -> DemoNode | None:
    removed = previous.next
    if removed is None:
        return None
    previous.next = removed.next
    removed.next = None
    return removed


lines: list[str] = []
head = DemoNode(10, DemoNode(20, DemoNode(30)))
removed = remove_after(head)
assert removed is not None and head.next is not None
lines.append(str(removed.value))
lines.append(f"{head.value} {head.next.value}")
lines.append("detached" if removed.next is None else "linked")
lines.append("none" if remove_after(head.next) is None else "removed")
print("\n".join(lines))
