const traceSearch = (items, target, trace) => {
  let first = 0;
  let last = items.length - 1;
  while (first <= last) {
    const middle = first + Math.floor((last - first) / 2);
    trace.push(`${first} ${last} ${middle} ${items[middle]}`);
    if (items[middle] === target) {
      return middle;
    }
    if (items[middle] < target) {
      first = middle + 1;
    } else {
      last = middle - 1;
    }
  }
  return -1;
};

const lines = [];
const items = ["ant", "bee", "cat", "dog", "fox"];
lines.push(String(traceSearch(items, "dog", lines)));
lines.push(String(traceSearch(items, "cow", lines)));
lines.push(String(traceSearch([], "dog", lines)));
console.log(lines.join("\n"));
