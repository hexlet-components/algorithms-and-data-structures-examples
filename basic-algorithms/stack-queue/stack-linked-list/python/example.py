from LinkedList import LinkedList


class Stack:
    items: LinkedList[int] = LinkedList()

    def push(self, value: int) -> None:
        self.items.add(value)

    def pop(self) -> int | None:
        return self.items.remove()

    def is_empty(self) -> bool:
        return self.items.head is None


stack = Stack()
stack.push(1)
stack.push(2)
stack.push(3)
print(stack.pop())  # 3
print(stack.pop())  # 2
print("empty" if stack.is_empty() else "not empty")  # not empty
print(stack.pop())  # 1
print("empty" if stack.is_empty() else "not empty")  # empty
