int[][] graph =
[
    [1, 2],
    [3],
    [3],
    [],
];
var edges = 0;
var degrees = new int[graph.Length];
for (var i = 0; i < graph.Length; i++)
{
    degrees[i] = graph[i].Length;
    edges += degrees[i];
}
int[][] rows =
[
    [graph.Length, edges],
    degrees,
];
var output = string.Join("\n", rows.Select(row => string.Join(",", row)));
Console.WriteLine(output);
if (output != "4,4\n2,1,1,0")
{
    throw new Exception("Unexpected result");
}
