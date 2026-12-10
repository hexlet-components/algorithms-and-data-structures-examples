import LinkedList from "./LinkedList.js";

class Hash {
  table = [];
  count = 0;

  hash(s) {
    const k = 65537;
    const m = 2 ** 20;

    let result = 0,
      power = 1;
    for (let i = 0; i < s.length; i++) {
      result = (result + power * s.charCodeAt(i)) % m;
      power = (power * k) % m;
    }

    return result;
  }

  calculateIndex(table, key) {
    return this.hash(key) % table.length;
  }

  rebuildTableIfNeed() {
    if (this.table.length == 0) {
      this.table.length = 128;
    } else {
      const loadFactor = this.count / this.table.length;
      if (loadFactor >= 0.8) {
        let newTable = new Array(this.table.length * 2);
        for (const list of this.table) {
          if (list === undefined) {
            continue;
          }
          for (let node = list.head; node !== null; node = node.next) {
            const pair = node.value;
            const newIndex = this.calculateIndex(newTable, pair.key);
            if (typeof newTable[newIndex] === "undefined") {
              newTable[newIndex] = new LinkedList();
            }

            newTable[newIndex].append(pair);
          }
        }

        this.table = newTable;
      }
    }
  }

  set(key, value) {
    this.rebuildTableIfNeed();

    const index = this.calculateIndex(this.table, key);
    if (typeof this.table[index] === "undefined") {
      this.table[index] = new LinkedList();
    }

    for (let node = this.table[index].head; node !== null; node = node.next) {
      if (node.value.key === key) {
        node.value.value = value;
        return;
      }
    }

    this.table[index].append({ key: key, value: value });
    this.count += 1;
  }

  get(key) {
    if (this.table.length === 0) {
      return undefined;
    }
    const index = this.calculateIndex(this.table, key);
    if (this.table[index] === undefined) {
      return undefined;
    }

    for (let node = this.table[index].head; node !== null; node = node.next) {
      const pair = node.value;
      if (pair.key === key) {
        return pair.value;
      }
    }

    return undefined;
  }
}

const table = new Hash();
for (let i = 0; i < 150; i++) {
  table.set(`key${i}`, i);
}
table.set("key7", 700);
console.log(table.get("key7")); // 700
console.log(table.get("key42")); // 42
console.log(table.get("key149")); // 149
console.log(table.get("missing") ?? "none"); // none
