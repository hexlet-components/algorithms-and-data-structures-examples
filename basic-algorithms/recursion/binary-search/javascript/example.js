const binarySearch = (items, value) => {
  let left = 0;
  let right = items.length - 1;

  while (left <= right) {
    const middle = Math.floor((left + right) / 2);

    if (value === items[middle]) {
      return middle;
    }

    if (value < items[middle]) {
      right = middle - 1;
    } else {
      left = middle + 1;
    }
  }

  return -1;
};

const items = [-3, -1, 1, 3, 5, 7, 9, 11];
console.log(binarySearch(items, 100)); // => -1
console.log(binarySearch(items, -1)); // => 1
console.log(binarySearch(items, 7)); // => 5
