from __future__ import annotations


def balanced(text: str) -> bool:
    stack: list[str] = []
    opening, closing = "([{", ")]}"
    for character in text:
        if character in opening:
            stack.append(character)
        else:
            index = closing.find(character)
            if index < 0 or not stack or stack.pop() != opening[index]:
                return False
    return not stack


lines: list[str] = []
for text in ["([])", "([)]", "(", ""]:
    lines.append("1" if balanced(text) else "0")
print("\n".join(lines))
