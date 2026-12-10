class DemoEntry {
  constructor(key, value, next = null) {
    this.key = key;
    this.value = value;
    this.next = next;
  }
}
const lookup = (buckets, key) => {
  let current = buckets[key % buckets.length];
  while (current !== null) {
    if (current.key === key) {
      return current.value;
    }
    current = current.next;
  }
  return "none";
};

const lines = [];
const buckets = Array(4).fill(null);
buckets[1] = new DemoEntry(1, "one", new DemoEntry(5, "five", new DemoEntry(9, "nine")));
for (const key of [5, 13, 2]) {
  lines.push(lookup(buckets, key));
}
console.log(lines.join("\n"));
