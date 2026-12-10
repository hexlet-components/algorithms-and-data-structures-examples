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
  [0, 4, -1],
  [-1, 0, 3],
  [-1, -1, 0],
];
const rows = [[pathCost(matrix, [0, 1, 2])], [pathCost(matrix, [2, 1, 0])]];
const output = rows.map((row) => row.join(",")).join("\n");
console.log(output);
if (output !== "7\n-1") {
  throw new Error("Unexpected result");
}
