const pathCost = (matrix, path) => {
  let total = 0;
  for (let i = 1; i < path.length; i++) {
    const weight = matrix[path[i - 1]][path[i]];
    if (weight < 0) {
      return -1;
    }
    total += weight;
  }
  return total;
};

const matrix = [
  [0, 10, 15, 20],
  [10, 0, 35, 25],
  [15, 35, 0, 30],
  [20, 25, 30, 0],
];
const rows = [
  [pathCost(matrix, [0, 1, 2, 3, 0])],
  [pathCost(matrix, [0, 1, 3, 2, 0])],
  [pathCost(matrix, [0, 1, 3, 2])],
];
const output = rows.map((row) => row.join(",")).join("\n");
console.log(output);
if (output !== "95\n80\n65") {
  throw new Error("Unexpected result");
}
