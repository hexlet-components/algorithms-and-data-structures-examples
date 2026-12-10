const verifyTour = (matrix, tour, limit) => {
  const n = matrix.length;
  if (tour.length !== n + 1 || tour[0] !== tour[n]) {
    return false;
  }
  const seen = new Set();
  let total = 0;
  for (let i = 0; i < n; i++) {
    const from = tour[i];
    const to = tour[i + 1];
    if (from < 0 || from >= n || to < 0 || to >= n || seen.has(from)) {
      return false;
    }
    seen.add(from);
    if (matrix[from][to] < 0) {
      return false;
    }
    total += matrix[from][to];
  }
  return total <= limit;
};

const matrix = [
  [0, 10, 15, 20],
  [10, 0, 35, 25],
  [15, 35, 0, 30],
  [20, 25, 30, 0],
];
const rows = [
  [Number(verifyTour(matrix, [0, 1, 3, 2, 0], 80))],
  [Number(verifyTour(matrix, [0, 1, 3, 2, 0], 79))],
  [Number(verifyTour(matrix, [0, 1, 0, 2, 0], 80))],
];
const output = rows.map((row) => row.join(",")).join("\n");
console.log(output);
if (output !== "1\n0\n0") {
  throw new Error("Unexpected result");
}
