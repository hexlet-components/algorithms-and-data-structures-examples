const balanced = (text) => {
  const stack = [];
  const opening = "([{",
    closing = ")]}";
  for (const character of text) {
    if (opening.includes(character)) {
      stack.push(character);
    } else {
      const index = closing.indexOf(character);
      if (index < 0 || stack.length === 0 || stack.pop() !== opening[index]) {
        return false;
      }
    }
  }
  return stack.length === 0;
};

const lines = [];
for (const text of ["([])", "([)]", "(", ""]) {
  lines.push(balanced(text) ? "1" : "0");
}
console.log(lines.join("\n"));
