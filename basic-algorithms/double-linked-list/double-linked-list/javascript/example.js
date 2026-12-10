class DoublyLinkedListNode {
  constructor(value, previous, next) {
    this.value = value;
    this.previous = previous;
    this.next = next;
  }
}

class DoublyLinkedList {
  head = null;
  tail = null;

  insertBegin(value) {
    if (this.head == null) {
      const node = new DoublyLinkedListNode(value, null, null);
      this.head = node;
      this.tail = node;
    } else {
      const node = new DoublyLinkedListNode(value, null, this.head);
      this.head.previous = node;
      this.head = node;
    }
  }

  insertEnd(value) {
    if (this.tail == null) {
      const node = new DoublyLinkedListNode(value, null, null);
      this.tail = node;
      this.head = node;
    } else {
      const node = new DoublyLinkedListNode(value, this.tail, null);
      this.tail.next = node;
      this.tail = node;
    }
  }

  removeBegin() {
    if (this.head == null) {
      return undefined;
    }

    const result = this.head.value;

    if (this.head == this.tail) {
      this.head = null;
      this.tail = null;
    } else {
      this.head = this.head.next;
      this.head.previous = null;
    }

    return result;
  }

  fore() {
    let iterator = {
      current: this.head,
    };

    iterator[Symbol.iterator] = function* () {
      while (this.current != null) {
        yield this.current.value;

        this.current = this.current.next;
      }
    };

    return iterator;
  }
}

const sum = (items) => {
  let result = 0;

  for (const item of items) {
    result = result + item;
  }

  return result;
};

const list = new DoublyLinkedList();
list.insertBegin(1);
list.insertBegin(2);
list.insertBegin(3);
list.insertBegin(4);

console.log(sum(list.fore())); // => 10

list.insertEnd(5);
console.log(`tail ${list.tail.value}`);
console.log(`sum ${sum(list.fore())}`);
console.log(`removeBegin ${list.removeBegin()}`);
console.log(`removeBegin ${list.removeBegin()}`);
console.log(`sum ${sum(list.fore())}`);
console.log(`removeBegin ${list.removeBegin()}`);
console.log(`removeBegin ${list.removeBegin()}`);
console.log(`removeBegin ${list.removeBegin()}`);
console.log(`empty ${list.head == null && list.tail == null ? "yes" : "no"}`);
