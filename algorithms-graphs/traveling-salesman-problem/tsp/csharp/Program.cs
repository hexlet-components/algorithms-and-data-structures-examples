var graph = new Graph(["A", "B", "C", "D", "E"]);
graph.AddEdge("A", "B", 100);
graph.AddEdge("A", "C", 162);
graph.AddEdge("A", "D", 162);
graph.AddEdge("A", "E", 100);
graph.AddEdge("B", "C", 100);
graph.AddEdge("B", "D", 162);
graph.AddEdge("B", "E", 162);
graph.AddEdge("C", "D", 100);
graph.AddEdge("C", "E", 162);
graph.AddEdge("D", "E", 100);

var route = graph.Tsp();
Console.WriteLine(string.Join(",", route!.Vertices));
Console.WriteLine(route.Weight);

// Route {
//     Vertices: ["A", "B", "C", "D", "E", "A"],
//     Weight: 500
// }

public class Graph
{
    public List<string> Vertices { get; }
    public int Size { get; }
    public int?[,] Edges { get; }

    public Graph(List<string> vertices)
    {
        Vertices = vertices;
        Size = vertices.Count;
        Edges = new int?[Size, Size];
    }

    public void AddEdge(string value1, string value2, int weight)
    {
        var row = Vertices.IndexOf(value1);
        var column = Vertices.IndexOf(value2);

        Edges[row, column] = weight;
        Edges[column, row] = weight;
    }

    public Route? Min { get; private set; }
    public HashSet<int> Seen { get; } = [];

    public Route? Tsp()
    {
        Bruteforce(0, new Route([Vertices[0]], 0));

        return Min;
    }

    private void Bruteforce(int i, Route current)
    {
        Seen.Add(i);

        if (Seen.Count == Size)
        {
            var weight = Edges[i, 0];

            if (weight != null)
            {
                var route = current.Add(Vertices[0], weight.Value);

                if (Min == null || Min.Weight > route.Weight)
                {
                    Min = route;
                }
            }
        }
        else
        {
            for (var j = 0; j < Size; j++)
            {
                var weight = Edges[i, j];

                if (weight != null && !Seen.Contains(j))
                {
                    Bruteforce(j, current.Add(Vertices[j], weight.Value));
                }
            }
        }

        Seen.Remove(i);
    }
}

public class Route
{
    public List<string> Vertices { get; }
    public int Weight { get; }

    public Route(List<string> vertices, int weight)
    {
        Vertices = vertices;
        Weight = weight;
    }

    public Route Add(string vertex, int incWeight)
    {
        List<string> nextVertices = [.. Vertices, vertex];

        return new Route(nextVertices, Weight + incWeight);
    }
}
