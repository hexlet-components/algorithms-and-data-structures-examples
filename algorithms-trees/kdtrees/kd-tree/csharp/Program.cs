List<Dictionary<string, int>> points =
[
    new() { ["x"] = 5, ["y"] = 5 },
    new() { ["x"] = 3, ["y"] = 4 },
    new() { ["x"] = 7, ["y"] = 2 },
    new() { ["x"] = 6, ["y"] = 8 },
    new() { ["x"] = 8, ["y"] = 6 },
];
var tree = KDTreeNode.BuildTree(points, 0, ["x", "y"], null)!;
tree = tree.RemoveNode(new() { ["x"] = 6, ["y"] = 99 })!;
Console.WriteLine($"{tree.Obj["x"]} {tree.Obj["y"]} {tree.Dimension}");
tree = tree.RemoveNode(new() { ["x"] = 6, ["y"] = 8 })!;
Console.WriteLine($"{tree.Obj["x"]} {tree.Obj["y"]} {tree.Dimension}");
tree.InsertNode(new() { ["x"] = 6, ["y"] = 1 });
var best = new List<(Dictionary<string, int> Point, double Distance)>();
tree.NearestSearch(new() { ["x"] = 6, ["y"] = 0 }, tree, best, 1);
Console.WriteLine($"{best[0].Point["x"]} {best[0].Point["y"]}");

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

    public void InsertNode(Dictionary<string, int> value)
    {
        if (HasPoint(value, this))
        {
            return;
        }

        InsertNode(value, this);
    }

    private void InsertNode(Dictionary<string, int> value, KDTreeNode parentNode)
    {
        var axis = Dimensions[parentNode.Dimension];
        var nextDimension = (parentNode.Dimension + 1) % Dimensions.Count;

        if (value[axis] < parentNode.Obj[axis])
        {
            if (parentNode.Left == null)
            {
                parentNode.Left = new KDTreeNode(value, nextDimension, parentNode);
            }
            else
            {
                InsertNode(value, parentNode.Left);
            }

            return;
        }

        if (parentNode.Right == null)
        {
            parentNode.Right = new KDTreeNode(value, nextDimension, parentNode);
        }
        else
        {
            InsertNode(value, parentNode.Right);
        }
    }

    private bool HasPoint(Dictionary<string, int> value, KDTreeNode? node)
    {
        if (node == null)
        {
            return false;
        }

        if (value["x"] == node.Obj["x"] && value["y"] == node.Obj["y"])
        {
            return true;
        }

        var axis = Dimensions[node.Dimension];
        if (value[axis] < node.Obj[axis])
        {
            return HasPoint(value, node.Left);
        }

        if (value[axis] > node.Obj[axis])
        {
            return HasPoint(value, node.Right);
        }

        return HasPoint(value, node.Left) || HasPoint(value, node.Right);
    }

    public KDTreeNode? RemoveNode(Dictionary<string, int> value)
    {
        return RemovePoint(value, this);
    }

    private KDTreeNode? FindMin(KDTreeNode? node, int dimension)
    {
        if (node == null)
        {
            return null;
        }

        if (node.Dimension == dimension)
        {
            return node.Left == null ? node : FindMin(node.Left, dimension);
        }

        var axis = Dimensions[dimension];
        var best = node;
        foreach (var child in new[] { node.Left, node.Right })
        {
            var candidate = FindMin(child, dimension);
            if (candidate != null && candidate.Obj[axis] < best.Obj[axis])
            {
                best = candidate;
            }
        }

        return best;
    }

    private KDTreeNode? RemovePoint(Dictionary<string, int> value, KDTreeNode? node)
    {
        if (node == null)
        {
            return null;
        }

        var axis = Dimensions[node.Dimension];
        if (value["x"] == node.Obj["x"] && value["y"] == node.Obj["y"])
        {
            if (node.Right != null)
            {
                var replacement = FindMin(node.Right, node.Dimension)!;
                node.Obj = replacement.Obj;
                node.Right = RemovePoint(replacement.Obj, node.Right);
            }
            else if (node.Left != null)
            {
                var replacement = FindMin(node.Left, node.Dimension)!;
                node.Obj = replacement.Obj;
                node.Right = RemovePoint(replacement.Obj, node.Left);
                node.Left = null;
            }
            else
            {
                return null;
            }
        }
        else
        {
            if (value[axis] <= node.Obj[axis])
            {
                node.Left = RemovePoint(value, node.Left);
            }

            if (value[axis] >= node.Obj[axis])
            {
                node.Right = RemovePoint(value, node.Right);
            }
        }

        if (node.Left != null)
        {
            node.Left.Parent = node;
        }

        if (node.Right != null)
        {
            node.Right.Parent = node;
        }

        return node;
    }

    public double Metric(Dictionary<string, int> point1, Dictionary<string, int> point2)
    {
        return Math.Sqrt(
            Math.Pow(point1["x"] - point2["x"], 2) + Math.Pow(point1["y"] - point2["y"], 2)
        );
    }

    public void NearestSearch(
        Dictionary<string, int> point,
        KDTreeNode? node,
        List<(Dictionary<string, int> Point, double Distance)> bestNodes,
        int maxNodes
    )
    {
        if (node == null || maxNodes <= 0)
        {
            return; // Достигнут конец дерева
        }

        // Расстояние между искомой точкой и текущим узлом дерева
        var ownDistance = Metric(point, node.Obj);

        if (bestNodes.Count < maxNodes || ownDistance < bestNodes[bestNodes.Count - 1].Distance)
        {
            if (bestNodes.Count == maxNodes)
            {
                bestNodes.RemoveAt(bestNodes.Count - 1); // Удаляем последний, если список лучших узлов заполнен
            }

            bestNodes.Add((node.Obj, ownDistance));
            bestNodes.Sort((a, b) => a.Distance.CompareTo(b.Distance)); // Сортируем по расстоянию
        }

        var axis = Dimensions[node.Dimension];

        // Расстояние до секущей линии узла. Если оно меньше худшего из найденных,
        // сосед ближе может лежать и во втором поддереве
        var axisDistance = Math.Abs(point[axis] - node.Obj[axis]);

        KDTreeNode? bestChild;
        KDTreeNode? otherChild;

        if (point[axis] < node.Obj[axis])
        {
            bestChild = node.Left;
            otherChild = node.Right;
        }
        else
        {
            bestChild = node.Right;
            otherChild = node.Left;
        }

        NearestSearch(point, bestChild, bestNodes, maxNodes); // Рекурсивно ищем в ближайшем поддереве

        if (bestNodes.Count < maxNodes || axisDistance <= bestNodes[bestNodes.Count - 1].Distance)
        {
            NearestSearch(point, otherChild, bestNodes, maxNodes); // Поиск в другом поддереве, если необходимо
        }
    }
}
