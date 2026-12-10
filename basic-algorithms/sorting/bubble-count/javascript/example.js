const bubbleCount = (items) => {
  let comparisons = 0;
  for (let end = items.length - 1; end > 0; end -= 1) {
    let swapped = false;
    for (let i = 0; i < end; i += 1) {
      comparisons += 1;
      if (items[i] > items[i + 1]) {
        [items[i], items[i + 1]] = [items[i + 1], items[i]];
        swapped = true;
      }
    }
    if (!swapped) {
      break;
    }
  }
  return comparisons;
};

const lines = [];
for (const items of [
  [1, 2, 3, 4],
  [4, 3, 2, 1],
  [2, 1, 2, 1],
]) {
  lines.push(String(bubbleCount(items)));
}
console.log(lines.join("\n"));
