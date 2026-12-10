const shortestPath = (graph, start, goal) => {
  const parent = Array(graph.length).fill(-1);
  const queue = [start];
  parent[start] = start;
  for (let head = 0; head < queue.length; head++) {
    const vertex = queue[head];
    for (const next of graph[vertex]) {
      if (parent[next] !== -1) {
        continue;
      }
      parent[next] = vertex;
      queue.push(next);
    }
  }
  if (parent[goal] === -1) {
    return [];
  }
  const path = [goal];
  while (path[path.length - 1] !== start) {
    path.push(parent[path[path.length - 1]]);
  }
  return path.reverse();
};

const graph = [[1, 2], [3], [3], [], []];
const rows = [
  shortestPath(graph, 0, 3),
  [shortestPath(graph, 0, 4).length],
  shortestPath(graph, 2, 2),
];
const output = rows.map((row) => row.join(",")).join("\n");
console.log(output);
if (output !== "0,1,3\n0\n2") {
  throw new Error("Unexpected result");
}
