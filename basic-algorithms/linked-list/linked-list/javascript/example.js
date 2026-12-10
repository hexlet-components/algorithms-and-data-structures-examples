class LinkedListNode {
  constructor(value, next) {
    this.value = value;
    this.next = next;
  }
}

class LinkedList {
  head = null;

  add(value) {
    this.head = new LinkedListNode(value, this.head);
  }

  insert(index, value) {
    if (this.head === null) {
      this.head = new LinkedListNode(value, null);
    } else if (index === 0) {
      this.add(value);
    } else {
      let current = this.head;
      while (current.next !== null && index > 1) {
        current = current.next;
        index = index - 1;
      }

      current.next = new LinkedListNode(value, current.next);
    }
  }

  contains(value) {
    let current = this.head;
    while (current !== null) {
      if (current.value === value) {
        return true;
      }

      current = current.next;
    }

    return false;
  }

  length() {
    let result = 0;
    let current = this.head;

    while (current !== null) {
      result = result + 1;
      current = current.next;
    }

    return result;
  }

  remove() {
    if (this.head === null) {
      return undefined;
    }

    const value = this.head.value;
    this.head = this.head.next;

    return value;
  }

  removeAt(index) {
    if (this.head === null) {
      return undefined;
    } else if (index === 0 || this.head.next === null) {
      return this.remove();
    } else {
      let current = this.head;
      while (current.next.next !== null && index > 1) {
        current = current.next;
        index = index - 1;
      }

      const value = current.next.value;
      current.next = current.next.next;

      return value;
    }
  }
}

const list = new LinkedList();
list.add(3);
list.add(12);
list.add(8);
list.add(5);
console.log(`length ${list.length()}`);
console.log(`contains 12 ${list.contains(12)}`);
console.log(`contains 7 ${list.contains(7)}`);
list.insert(2, 10);
list.insert(0, 1);
list.insert(9, 7);
console.log(`length ${list.length()}`);
console.log(`removeAt 2 ${list.removeAt(2)}`);
console.log(`removeAt 9 ${list.removeAt(9)}`);
console.log(`remove ${list.remove()}`);
console.log(`remove ${list.remove()}`);
console.log(`length ${list.length()}`);
