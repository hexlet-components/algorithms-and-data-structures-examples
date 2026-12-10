var root = new BinaryTreeNode(8, null);
root.Left = new BinaryTreeNode(3, root);
root.Right = new BinaryTreeNode(10, root);
root.Left.Left = new BinaryTreeNode(1, root.Left);
root.Left.Right = new BinaryTreeNode(6, root.Left);

var paths = BinaryPaths.CollectPaths(root, []);
foreach (var path in paths)
{
    Console.WriteLine(string.Join(" ", path));
}

public class BinaryTreeNode
{
    public BinaryTreeNode? Left { get; set; } // ссылка на левый дочерний узел
    public BinaryTreeNode? Right { get; set; } // ссылка на правый дочерний
    public BinaryTreeNode? Parent { get; set; } // ссылка на родителя
    public int Value { get; set; } // полезная нагрузка

    public BinaryTreeNode(int value, BinaryTreeNode? parent)
    {
        Parent = parent;
        Value = value;
    }
}

public static class BinaryPaths
{
    public static List<List<int>> CollectPaths(BinaryTreeNode? node, List<int> path)
    {
        if (node == null)
        {
            return [];
        }

        var nextPath = new List<int>(path) { node.Value };
        if (node.Left == null && node.Right == null)
        {
            return [nextPath];
        }

        var result = CollectPaths(node.Left, nextPath);
        result.AddRange(CollectPaths(node.Right, nextPath));
        return result;
    }
}
