var graph = new Graph();

graph.AddVertex("Москва");
graph.AddVertex("Санкт Петербург");
graph.AddVertex("Калининград");
graph.AddVertex("Омск");
graph.AddVertex("Новосибирск");
graph.AddVertex("Якутск");

graph.AddEdge("Санкт Петербург", "Калининград");
graph.AddEdge("Калининград", "Москва");
graph.AddEdge("Калининград", "Якутск");
graph.AddEdge("Москва", "Якутск");
graph.AddEdge("Москва", "Омск");
graph.AddEdge("Москва", "Новосибирск");
graph.AddEdge("Омск", "Новосибирск");

Console.WriteLine(string.Join(", ", graph.Dfs("Новосибирск", "Калининград")));

public class Vertex
{
    public string Value { get; }
    public List<Vertex> AdjacentVertices { get; } = [];

    public Vertex(string value)
    {
        Value = value;
    }

    public void AddLink(Vertex vertex)
    {
        if (!IsLinked(vertex))
        {
            AdjacentVertices.Add(vertex);
            vertex.AdjacentVertices.Add(this);
        }
    }

    public bool IsLinked(Vertex vertex)
    {
        return AdjacentVertices.Contains(vertex);
    }
}

public class Graph
{
    public List<Vertex> Vertices { get; } = [];

    public Vertex? GetVertex(string value)
    {
        return Vertices.Find(vertex => vertex.Value == value);
    }

    public void AddVertex(string value)
    {
        if (GetVertex(value) == null)
        {
            Vertices.Add(new Vertex(value));
        }
    }

    public void AddEdge(string value1, string value2)
    {
        var vertex1 = GetVertex(value1);
        var vertex2 = GetVertex(value2);

        if (vertex1 != null && vertex2 != null)
        {
            vertex1.AddLink(vertex2);
        }
    }

    private void RecursiveDepthFirstSearch(
        string current,
        string end,
        List<string> visited,
        List<string> routes
    )
    {
        visited.Add(current);

        if (current == end)
        {
            routes.Add(string.Join("-", visited));
        }
        else
        {
            var neighbours = GetVertex(current)!.AdjacentVertices;

            foreach (var neighbour in neighbours)
            {
                if (!visited.Contains(neighbour.Value))
                {
                    RecursiveDepthFirstSearch(neighbour.Value, end, visited, routes);
                }
            }
        }

        visited.RemoveAt(visited.Count - 1);
    }

    public List<string> Dfs(string start, string end)
    {
        List<string> visited = [];
        List<string> routes = [];

        RecursiveDepthFirstSearch(start, end, visited, routes);

        return routes;
    }
}
