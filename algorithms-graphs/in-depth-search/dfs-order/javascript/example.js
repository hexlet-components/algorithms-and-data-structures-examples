const dfsOrder = (graph, start) => {
  const stack = [start];
  const seen = new Set();
  const order = [];
  while (stack.length > 0) {
    const vertex = stack.pop();
    if (seen.has(vertex)) {
      continue;
    }
    seen.add(vertex);
    order.push(vertex);
    for (let i = graph[vertex].length - 1; i >= 0; i--) {
      stack.push(graph[vertex][i]);
    }
  }
  return order;
};

const graph = [[1, 2], [2], [0], []];
const rows = [dfsOrder(graph, 0), dfsOrder(graph, 3)];
const output = rows.map((row) => row.join(",")).join("\n");
console.log(output);
if (output !== "0,1,2\n3") {
  throw new Error("Unexpected result");
}
