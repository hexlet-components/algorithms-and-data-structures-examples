from LinkedList import LinkedList


class Stack:
    items = LinkedList()

    def push(self, value):
        self.items.add(value)

    def pop(self):
        return self.items.remove()

    def is_empty(self):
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
