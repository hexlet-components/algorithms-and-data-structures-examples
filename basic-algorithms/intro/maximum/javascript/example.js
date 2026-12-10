const maximum = (values) => {
  let best = values[0];
  for (const value of values) {
    if (value > best) {
      best = value;
    }
  }
  return best;
};

console.log(maximum([47, 19, 82, 35]));
