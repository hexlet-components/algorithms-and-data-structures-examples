const hasCycle = (graph) => {
  const state = Array(graph.length).fill(0);
  const visit = (vertex) => {
    if (state[vertex] === 1) {
      return true;
    }
    if (state[vertex] === 2) {
      return false;
    }
    state[vertex] = 1;
    for (const next of graph[vertex]) {
      if (visit(next)) {
        return true;
      }
    }
    state[vertex] = 2;
    return false;
  };
  return graph.some((_, vertex) => state[vertex] === 0 && visit(vertex));
};

const rows = [
  [Number(hasCycle([[1, 2], [3], [3], []]))],
  [Number(hasCycle([[1, 2], [3], [3], [0]]))],
];
const output = rows.map((row) => row.join(",")).join("\n");
console.log(output);
if (output !== "0\n1") {
  throw new Error("Unexpected result");
}
