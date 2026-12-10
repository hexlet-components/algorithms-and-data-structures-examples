const removeDuplicates = (items) => {
  const visited = new Set();
  for (let i = 0; i < items.length; i++) {
    if (visited.has(items[i])) {
      items.splice(i, 1);
      i--;
    } else {
      visited.add(items[i]);
    }
  }
};

const items = [3, 1, 3, 2, 1, 3, 4, 2];
removeDuplicates(items);
console.log(items.join(" "));
