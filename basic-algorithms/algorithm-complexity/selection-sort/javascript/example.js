const selectionSort = (items) => {
  for (let i = 0; i < items.length - 1; i++) {
    let indexMin = i;
    for (let j = i + 1; j < items.length; j++) {
      if (items[j] < items[indexMin]) indexMin = j;
    }

    const t = items[i];
    items[i] = items[indexMin];
    items[indexMin] = t;
  }
};

const items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28];
selectionSort(items);
console.log(items.join(" "));
