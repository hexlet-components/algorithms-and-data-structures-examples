List<Dictionary<string, int>> points =
[
    new() { ["x"] = 1, ["y"] = 2 },
    new() { ["x"] = 3, ["y"] = 4 },
    new() { ["x"] = 5, ["y"] = 6 },
    new() { ["x"] = 7, ["y"] = 8 },
];

List<string> dimensions = ["x", "y"];

var tree = KDTreeNode.BuildTree(points, 0, dimensions, null);
Console.WriteLine($"{tree!.Obj["x"]} {tree.Obj["y"]}");
Console.WriteLine($"{tree.Left!.Obj["x"]} {tree.Left.Obj["y"]}");
Console.WriteLine($"{tree.Right!.Obj["x"]} {tree.Right.Obj["y"]}");
Console.WriteLine($"{tree.Left.Left!.Obj["x"]} {tree.Left.Left.Obj["y"]}");

public class KDTreeNode
{
    public static readonly List<string> Dimensions = ["x", "y"];

    public Dictionary<string, int> Obj { get; set; }
    public int Dimension { get; set; }
    public KDTreeNode? Right { get; set; }
    public KDTreeNode? Left { get; set; }
    public KDTreeNode? Parent { get; set; }

    public KDTreeNode(Dictionary<string, int> obj, int dimension, KDTreeNode? parent)
    {
        Parent = parent;
        Obj = obj;
        Dimension = dimension;
    }

    public static KDTreeNode? BuildTree(
        List<Dictionary<string, int>> points,
        int depth,
        List<string> dimensions,
        KDTreeNode? parent
    )
    {
        // Здесь выбираем, на какой оси проводим разбиение пространства
        var dim = depth % dimensions.Count;
        int median;
        KDTreeNode node;

        if (points.Count == 0)
        {
            return null;
        }

        if (points.Count == 1)
        {
            return new KDTreeNode(points[0], dim, parent);
        }

        points.Sort((a, b) => a[dimensions[dim]].CompareTo(b[dimensions[dim]]));

        median = points.Count / 2; // Выбираем медиану и добавляем ее в дерево
        node = new KDTreeNode(points[median], dim, parent);

        // Правое и левое подпростанство продолжаем делить рекурсивно
        node.Left = BuildTree(points.GetRange(0, median), depth + 1, dimensions, node);
        node.Right = BuildTree(
            points.GetRange(median + 1, points.Count - median - 1),
            depth + 1,
            dimensions,
            node
        );

        return node;
    }
}
