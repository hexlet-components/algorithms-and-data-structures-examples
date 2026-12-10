var graph = new Graph(["0", "1", "2", "3", "4", "5", "6"]);
graph.AddEdge("0", "1");
graph.AddEdge("1", "2");
graph.AddEdge("1", "5");
graph.AddEdge("2", "3");
graph.AddEdge("2", "4");
graph.AddEdge("5", "6");
graph.AddEdge("6", "0");

var cycle = graph.FindCycle(); // ["1", "5", "6", "0"]
ArgumentNullException.ThrowIfNull(cycle);
Console.WriteLine(string.Join(",", cycle));

public class Graph
{
    private const int White = 0;
    private const int Gray = 1;
    private const int Black = 2;

    public List<string> Vertices { get; }
    public int Size { get; }
    public bool[,] Edges { get; }

    public Graph(List<string> vertices)
    {
        Vertices = vertices;
        Size = vertices.Count;
        Edges = new bool[Size, Size];
    }

    public void AddEdge(string value1, string value2)
    {
        var row = Vertices.IndexOf(value1);
        var column = Vertices.IndexOf(value2);

        if (row == -1 || column == -1)
        {
            throw new ArgumentException("One or both vertices not found");
        }

        Edges[row, column] = true;
    }

    public List<string>? FindCycle()
    {
        var colors = new int[Size];

        for (var i = 0; i < Size; i++)
        {
            var result = Visit(i, colors);

            if (result != null)
            {
                result.Reverse(); // чтобы путь шел по порядку

                return result;
            }
        }

        return null; // цикла нет
    }

    private List<string>? Visit(int i, int[] colors)
    {
        if (colors[i] == Gray)
        {
            return [Vertices[i]]; // старт цикла
        }

        if (colors[i] == Black)
        {
            return null;
        }

        colors[i] = Gray;

        for (var j = 0; j < Size; j++)
        {
            if (!Edges[i, j])
            {
                continue;
            }

            var result = Visit(j, colors);

            if (result != null)
            {
                // замкнуть цикл, если мы вернулись к стартовой вершине
                if (result[0] == Vertices[i])
                {
                    return result;
                }

                result.Add(Vertices[i]);

                return result;
            }
        }

        colors[i] = Black;

        return null;
    }
}
