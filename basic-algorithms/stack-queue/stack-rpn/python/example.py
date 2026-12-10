class Stack:
    items: list[float] = []

    def push(self, value: float) -> None:
        self.items.append(value)

    def pop(self) -> float:
        return self.items.pop()

    def is_empty(self) -> bool:
        return len(self.items) == 0


stack = Stack()
expression = "3 2 + 4 5 + *"
lexems = expression.split(" ")
for lexem in lexems:
    # В Python версии 3.10 и выше возможно использовать конструкцию match/case, но в данном случае рассмотрим реализацию через if/else
    if lexem == "+":
        b = stack.pop()
        a = stack.pop()
        stack.push(a + b)

    elif lexem == "-":
        b = stack.pop()
        a = stack.pop()
        stack.push(a - b)

    elif lexem == "*":
        b = stack.pop()
        a = stack.pop()
        stack.push(a * b)

    elif lexem == "/":
        b = stack.pop()
        a = stack.pop()
        stack.push(a / b)

    else:
        stack.push(float(lexem))

print(int(stack.pop()))  # 45
