class DemoNode {
  constructor(value, next = null) {
    this.value = value;
    this.next = next;
  }
}
const removeAfter = (previous) => {
  const removed = previous.next;
  if (removed === null) {
    return null;
  }
  previous.next = removed.next;
  removed.next = null;
  return removed;
};

const lines = [];
const head = new DemoNode(10, new DemoNode(20, new DemoNode(30)));
const removed = removeAfter(head);
lines.push(String(removed.value));
lines.push(`${head.value} ${head.next.value}`);
lines.push(removed.next === null ? "detached" : "linked");
lines.push(removeAfter(head.next) === null ? "none" : "removed");
console.log(lines.join("\n"));
