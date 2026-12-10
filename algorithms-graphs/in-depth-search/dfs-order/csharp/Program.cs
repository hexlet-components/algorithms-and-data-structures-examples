int[][] graph =
[
    [1, 2],
    [2],
    [0],
    [],
];
int[][] rows = [DfsOrder(graph, 0), DfsOrder(graph, 3)];
var output = string.Join("\n", rows.Select(row => string.Join(",", row)));
Console.WriteLine(output);
if (output != "0,1,2\n3")
{
    throw new Exception("Unexpected result");
}

static int[] DfsOrder(int[][] graph, int start)
{
    var stack = new Stack<int>();
    var order = new List<int>();
    var seen = new bool[graph.Length];
    stack.Push(start);
    while (stack.Count > 0)
    {
        var vertex = stack.Pop();
        if (seen[vertex])
        {
            continue;
        }
        seen[vertex] = true;
        order.Add(vertex);
        for (var i = graph[vertex].Length - 1; i >= 0; i--)
        {
            stack.Push(graph[vertex][i]);
        }
    }
    return order.ToArray();
}
