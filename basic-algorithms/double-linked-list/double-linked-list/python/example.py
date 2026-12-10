from collections.abc import Iterable, Iterator


class DoublyLinkedListNode[T]:
    def __init__(
        self,
        value: T,
        previous: DoublyLinkedListNode[T] | None,
        next: DoublyLinkedListNode[T] | None,
    ) -> None:
        self.value = value
        self.previous = previous
        self.next = next


class DoublyLinkedList[T]:
    head: DoublyLinkedListNode[T] | None = None
    tail: DoublyLinkedListNode[T] | None = None

    def insert_begin(self, value: T) -> None:
        if self.head is None:
            node = DoublyLinkedListNode(value, None, None)
            self.head = node
            self.tail = node
        else:
            node = DoublyLinkedListNode(value, None, self.head)
            self.head.previous = node
            self.head = node

    def insert_end(self, value: T) -> None:
        if self.tail is None:
            node = DoublyLinkedListNode(value, None, None)
            self.tail = node
            self.head = node
        else:
            node = DoublyLinkedListNode(value, self.tail, None)
            self.tail.next = node
            self.tail = node

    def remove_begin(self) -> T | None:
        if self.head is None:
            return None

        result = self.head.value

        if self.head == self.tail:
            self.head = None
            self.tail = None
        else:
            self.head = self.head.next
            assert self.head is not None
            self.head.previous = None

        return result

    def fore(self) -> Iterator[T]:
        current = self.head
        while current is not None:
            yield current.value
            current = current.next


def sum(items: Iterable[int]) -> int:
    result = 0
    for item in items:
        result = result + item

    return result


lst = DoublyLinkedList()
lst.insert_begin(1)
lst.insert_begin(2)
lst.insert_begin(3)
lst.insert_begin(4)

print(sum(lst.fore()))  # => 10

lst.insert_end(5)
assert lst.tail is not None
print(f"tail {lst.tail.value}")
print(f"sum {sum(lst.fore())}")
print(f"removeBegin {lst.remove_begin()}")
print(f"removeBegin {lst.remove_begin()}")
print(f"sum {sum(lst.fore())}")
print(f"removeBegin {lst.remove_begin()}")
print(f"removeBegin {lst.remove_begin()}")
print(f"removeBegin {lst.remove_begin()}")
print(f"empty {'yes' if lst.head is None and lst.tail is None else 'no'}")
