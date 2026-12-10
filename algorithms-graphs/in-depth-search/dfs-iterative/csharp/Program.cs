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

Console.WriteLine(string.Join(", ", graph.IterativeDfs("Новосибирск", "Калининград")));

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

    public List<string> IterativeDfs(string startValue, string endValue)
    {
        var start = GetVertex(startValue)!;
        List<string> routes = [];
        var vertices = new Stack<(Vertex Current, List<string> Visited)>();
        vertices.Push((start, []));

        while (vertices.Count > 0)
        {
            var top = vertices.Pop();
            var current = top.Current;
            List<string> visited = [.. top.Visited, current.Value];

            if (current.Value == endValue)
            {
                routes.Add(string.Join("-", visited));
            }
            else
            {
                foreach (var neighbour in current.AdjacentVertices)
                {
                    if (!visited.Contains(neighbour.Value))
                    {
                        vertices.Push((neighbour, visited));
                    }
                }
            }
        }

        return routes;
    }
}
