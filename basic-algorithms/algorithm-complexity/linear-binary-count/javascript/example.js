const linearCount = (items, target) => {
  let checks = 0;
  for (const value of items) {
    checks += 1;
    if (value === target) {
      break;
    }
  }
  return checks;
};

const binaryCount = (items, target) => {
  let first = 0;
  let last = items.length - 1;
  let checks = 0;
  while (first <= last) {
    const middle = first + Math.floor((last - first) / 2);
    checks += 1;
    if (items[middle] === target) {
      break;
    }
    if (items[middle] < target) {
      first = middle + 1;
    } else {
      last = middle - 1;
    }
  }
  return checks;
};

const lines = [];
for (const size of [8, 16, 32]) {
  const items = Array.from({ length: size }, (_, i) => i);
  lines.push(`${size} ${linearCount(items, size)} ${binaryCount(items, size)}`);
}
console.log(lines.join("\n"));
