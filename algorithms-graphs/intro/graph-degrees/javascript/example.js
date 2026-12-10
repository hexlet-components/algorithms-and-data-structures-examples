const graph = [[1, 2], [3], [3], []];
const edges = graph.reduce((sum, neighbours) => sum + neighbours.length, 0);
const rows = [[graph.length, edges], graph.map((neighbours) => neighbours.length)];
const output = rows.map((row) => row.join(",")).join("\n");
console.log(output);
if (output !== "4,4\n2,1,1,0") {
  throw new Error("Unexpected result");
}
