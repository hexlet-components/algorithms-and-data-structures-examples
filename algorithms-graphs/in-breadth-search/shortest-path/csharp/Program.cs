int[][] graph =
[
    [1, 2],
    [3],
    [3],
    [],
    [],
];
int[][] rows =
[
    ShortestPath(graph, 0, 3),
    [ShortestPath(graph, 0, 4).Length],
    ShortestPath(graph, 2, 2),
];
var output = string.Join("\n", rows.Select(row => string.Join(",", row)));
Console.WriteLine(output);
if (output != "0,1,3\n0\n2")
{
    throw new Exception("Unexpected result");
}

static int[] ShortestPath(int[][] graph, int start, int goal)
{
    var parent = new int[graph.Length];
    Array.Fill(parent, -1);
    var queue = new List<int> { start };
    parent[start] = start;
    for (var head = 0; head < queue.Count; head++)
    {
        var vertex = queue[head];
        foreach (var next in graph[vertex])
        {
            if (parent[next] != -1)
            {
                continue;
            }
            parent[next] = vertex;
            queue.Add(next);
        }
    }
    if (parent[goal] == -1)
    {
        return [];
    }
    var path = new List<int> { goal };
    while (path[^1] != start)
    {
        path.Add(parent[path[^1]]);
    }
    path.Reverse();
    return path.ToArray();
}
