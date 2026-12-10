int[][] rows =
[
    [
        HasCycle([
            [1, 2],
            [3],
            [3],
            [],
        ])
            ? 1
            : 0,
    ],
    [
        HasCycle([
            [1, 2],
            [3],
            [3],
            [0],
        ])
            ? 1
            : 0,
    ],
];
var output = string.Join("\n", rows.Select(row => string.Join(",", row)));
Console.WriteLine(output);
if (output != "0\n1")
{
    throw new Exception("Unexpected result");
}

static bool Visit(int[][] graph, int[] state, int vertex)
{
    if (state[vertex] == 1)
    {
        return true;
    }
    if (state[vertex] == 2)
    {
        return false;
    }
    state[vertex] = 1;
    foreach (var next in graph[vertex])
    {
        if (Visit(graph, state, next))
        {
            return true;
        }
    }
    state[vertex] = 2;
    return false;
}

static bool HasCycle(int[][] graph)
{
    var state = new int[graph.Length];
    for (var vertex = 0; vertex < graph.Length; vertex++)
    {
        if (state[vertex] == 0 && Visit(graph, state, vertex))
        {
            return true;
        }
    }
    return false;
}
