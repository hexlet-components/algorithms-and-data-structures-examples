const sum = (items) => {
  let result = 0;
  for (let i = 0; i < items.length; i++) {
    result = result + items[i];
  }

  return result;
};

console.log(sum([1, 2, 3, 4])); // 10
