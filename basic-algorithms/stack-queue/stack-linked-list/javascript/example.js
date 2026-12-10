import LinkedList from "./LinkedList.js";

class Stack {
  items = new LinkedList();

  push(value) {
    this.items.add(value);
  }

  pop() {
    return this.items.remove();
  }

  isEmpty() {
    return this.items.head == null;
  }
}

const stack = new Stack();
stack.push(1);
stack.push(2);
stack.push(3);
console.log(stack.pop()); // 3
console.log(stack.pop()); // 2
console.log(stack.isEmpty() ? "empty" : "not empty"); // not empty
console.log(stack.pop()); // 1
console.log(stack.isEmpty() ? "empty" : "not empty"); // empty
