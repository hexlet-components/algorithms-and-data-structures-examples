const greedyValue = (weights, values, capacity) => {
  let total = 0;
  for (let i = 0; i < weights.length; i++) {
    if (weights[i] <= capacity) {
      capacity -= weights[i];
      total += values[i];
    }
  }
  return total;
};

const rows = [[greedyValue([10, 20, 30], [60, 100, 120], 50)], [100 + 120]];
const output = rows.map((row) => row.join(",")).join("\n");
console.log(output);
if (output !== "160\n220") {
  throw new Error("Unexpected result");
}
