class LinkedListNode:
    def __init__(
        self, value: dict[str, int | str], next: LinkedListNode | None
    ) -> None:
        self.value = value
        self.next = next


class LinkedList:
    def __init__(self) -> None:
        self.head: LinkedListNode | None = None

    def add(self, value: dict[str, int | str]) -> None:
        self.head = LinkedListNode(value, self.head)

    def insert(self, index: int, value: dict[str, int | str]) -> None:
        if self.head is None:
            self.head = LinkedListNode(value, None)
        elif index == 0:
            self.add(value)
        else:
            current = self.head
            while current.next is not None and index > 1:
                current = current.next
                index = index - 1

            current.next = LinkedListNode(value, current.next)

    def contains(self, value: dict[str, int | str]) -> bool:
        current = self.head
        while current is not None:
            if current.value == value:
                return True
            current = current.next
        return False

    def length(self) -> int:
        result = 0
        current = self.head

        while current is not None:
            result += 1
            current = current.next

        return result

    def remove(self) -> dict[str, int | str] | None:
        if self.head is None:
            return None

        value = self.head.value
        self.head = self.head.next

        return value

    def remove_at(self, index: int) -> dict[str, int | str] | None:
        if self.head is None:
            return None

        elif index == 0 or self.head.next is None:
            return self.remove()

        else:
            current = self.head
            while (
                current.next is not None and current.next.next is not None and index > 1
            ):
                current = current.next
                index -= 1

            assert current.next is not None
            value = current.next.value
            current.next = current.next.next

            return value

    def append(self, value: dict[str, int | str]) -> None:
        self.insert(self.length(), value)
