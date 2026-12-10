const priority = (row, column, elapsed, goalRow, goalColumn) => {
  const remaining = Math.abs(row - goalRow) + Math.abs(column - goalColumn);
  return elapsed + remaining;
};

const rows = [[priority(0, 1, 2, 2, 2)], [priority(1, 2, 3, 2, 2)]];
const output = rows.map((row) => row.join(",")).join("\n");
console.log(output);
if (output !== "5\n4") {
  throw new Error("Unexpected result");
}
