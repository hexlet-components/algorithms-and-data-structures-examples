const reduceRows = (matrix) => {
  let bound = 0;
  for (const row of matrix) {
    const minimum = Math.min(...row.filter((value) => value >= 0));
    bound += minimum;
    for (let i = 0; i < row.length; i++) {
      if (row[i] >= 0) {
        row[i] -= minimum;
      }
    }
  }
  return bound;
};

const matrix = [
  [-1, 2, 7],
  [3, -1, 4],
  [5, 6, -1],
];
const bound = reduceRows(matrix);
const rows = [[bound], matrix[0]];
const output = rows.map((row) => row.join(",")).join("\n");
console.log(output);
if (output !== "10\n-1,0,5") {
  throw new Error("Unexpected result");
}
