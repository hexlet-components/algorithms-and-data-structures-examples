class LinkedListNode:
    def __init__(self, value: int, next: LinkedListNode | None) -> None:
        self.value = value
        self.next = next


class LinkedList:
    def __init__(self) -> None:
        self.head: LinkedListNode | None = None

    def add(self, value: int) -> None:
        self.head = LinkedListNode(value, self.head)

    def insert(self, index: int, value: int) -> None:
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

    def contains(self, value: int) -> bool:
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

    def remove(self) -> int | None:
        if self.head is None:
            return None

        value = self.head.value
        self.head = self.head.next

        return value

    def remove_at(self, index: int) -> int | None:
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


lst = LinkedList()
lst.add(3)
lst.add(12)
lst.add(8)
lst.add(5)
print(f"length {lst.length()}")
print(f"contains 12 {str(lst.contains(12)).lower()}")
print(f"contains 7 {str(lst.contains(7)).lower()}")
lst.insert(2, 10)
lst.insert(0, 1)
lst.insert(9, 7)
print(f"length {lst.length()}")
print(f"removeAt 2 {lst.remove_at(2)}")
print(f"removeAt 9 {lst.remove_at(9)}")
print(f"remove {lst.remove()}")
print(f"remove {lst.remove()}")
print(f"length {lst.length()}")
