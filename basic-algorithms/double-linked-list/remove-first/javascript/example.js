class DemoNode {
  constructor(value, previous = null, next = null) {
    this.value = value;
    this.previous = previous;
    this.next = next;
  }
}
class DemoList {
  constructor() {
    this.head = null;
    this.tail = null;
  }
  removeFirst() {
    if (this.head === null) {
      return -1;
    }
    const removed = this.head;
    this.head = removed.next;
    if (this.head === null) {
      this.tail = null;
    } else {
      this.head.previous = null;
    }
    removed.next = null;
    return removed.value;
  }
}

const lines = [];
const list = new DemoList();
list.head = new DemoNode(10);
list.tail = new DemoNode(20, list.head);
list.head.next = list.tail;
lines.push(String(list.removeFirst()));
lines.push(`${list.head.value} ${list.tail.value}`);
if (list.head.previous !== null) {
  throw new Error("previous");
}
lines.push(String(list.removeFirst()), String(list.removeFirst()));
lines.push(list.head === null && list.tail === null ? "empty" : "broken");
console.log(lines.join("\n"));
