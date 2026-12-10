const sum = (items) => {
  let result = 0;

  for (const item of items) {
    result = result + item;
  }

  return result;
};

console.log(sum([1, 2, 3, 4])); // => 10
