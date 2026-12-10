class Stack:
    items = []

    def push(self, value):
        self.items.append(value)

    def pop(self):
        return self.items.pop()

    def is_empty(self):
        return len(self.items) == 0


stack = Stack()
expression = "3 2 + 4 5 + *"
lexems = expression.split(" ")
for lexem in lexems:
    # В Python версии 3.10 и выше возможно использовать конструкцию match/case, но в данном случае рассмотрим реализацию через if/else
    if lexem == "+":
        a = stack.pop()
        b = stack.pop()
        stack.push(a + b)

    elif lexem == "-":
        a = stack.pop()
        b = stack.pop()
        stack.push(a - b)

    elif lexem == "*":
        a = stack.pop()
        b = stack.pop()
        stack.push(a * b)

    elif lexem == "/":
        a = stack.pop()
        b = stack.pop()
        stack.push(a / b)

    else:
        stack.push(float(lexem))

print(int(stack.pop()))  # 45
