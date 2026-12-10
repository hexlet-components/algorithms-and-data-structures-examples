const astar = (map, fromRow, fromColumn, toRow, toColumn) => {
  const pack = (row, column) => `${row}:${column}`;
  const unpack = (cell) => cell.split(":").map((x) => parseInt(x, 10));

  const visited = new Set();
  const isValidNeighbour = (row, column) => {
    if (row < 0 || row >= map.length) {
      return false;
    }

    if (column < 0 || column >= map[row].length) {
      return false;
    }

    const cell = pack(row, column);
    if (visited.has(cell)) {
      return false;
    }

    return true;
  };

  const minDistance = (fromRow, fromColumn, toRow, toColumn) =>
    Math.hypot(toRow - fromRow, toColumn - fromColumn);

  const priorityQueue = [];
  priorityQueue.shiftMin = function () {
    let minIndex = 0;
    let minPriority = this[minIndex].priority;

    for (let i = 1; i < this.length; i += 1) {
      if (minPriority > this[i].priority) {
        minIndex = i;
        minPriority = this[i].priority;
      }
    }

    const result = this[minIndex];
    this.splice(minIndex, 1);

    return result;
  };

  priorityQueue.push({
    priority: minDistance(fromRow, fromColumn, toRow, toColumn),
    elapsed: 0,
    cell: pack(fromRow, fromColumn),
    path: [],
  });

  while (priorityQueue.length > 0) {
    const top = priorityQueue.shiftMin();
    const [row, column] = unpack(top.cell);
    const path = [...top.path, top.cell];
    if (row === toRow && column === toColumn) {
      return path;
    }

    visited.add(top.cell);

    const tryAddCell = (row, column) => {
      if (isValidNeighbour(row, column)) {
        const nextCell = pack(row, column);
        const elapsed = top.elapsed + map[row][column];
        const remaining = minDistance(row, column, toRow, toColumn);
        priorityQueue.push({
          priority: elapsed + remaining,
          elapsed,
          cell: nextCell,
          path,
        });
      }
    };

    tryAddCell(row - 1, column);
    tryAddCell(row + 1, column);
    tryAddCell(row, column - 1);
    tryAddCell(row, column + 1);
  }

  return null;
};

const map = [
  [1, 1, 2, 2, 2, 2, 2, 2, 2, 1],
  [1, 1, 2, 2, 2, 2, 2, 2, 2, 1],
  [1, 1, 1, 999, 999, 999, 999, 2, 2, 1],
  [1, 1, 1, 1, 1, 3, 999, 2, 1, 1],
  [1, 1, 1, 1, 1, 3, 999, 1, 1, 3],
  [1, 1, 1, 1, 2, 3, 999, 1, 2, 3],
  [1, 1, 1, 1, 2, 3, 999, 1, 3, 4],
  [1, 1, 1, 1, 1, 3, 3, 1, 3, 4],
  [1, 1, 1, 1, 1, 3, 3, 1, 3, 4],
  [1, 1, 1, 1, 1, 1, 1, 1, 1, 4],
];

console.log(astar(map, 5, 4, 0, 9).join(" ")); // 5:4 6:4 7:4 7:5 7:6 7:7 6:7 5:7 4:7 4:8 3:8 3:9 2:9 1:9 0:9
