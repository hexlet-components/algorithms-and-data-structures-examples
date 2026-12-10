var root = new BTreeNode(20, null);
root.Keys = [20, 40];
foreach (var keys in new[] { new[] { 5, 10 }, new[] { 25, 30 }, new[] { 45, 50 } })
{
    var child = new BTreeNode(keys[0], root);
    child.Keys = [.. keys];
    child.Leaf = true;
    root.Children.Add(child);
}

var found30 = BTreeTrace.TraceSearch(root, 30);
Console.WriteLine(found30 ? 1 : 0);
var found35 = BTreeTrace.TraceSearch(root, 35);
Console.WriteLine(found35 ? 1 : 0);

public class BTreeNode
{
    public bool Leaf { get; set; } // Флаг показывает, что текущий узел является листовым
    public List<int> Keys { get; set; } // Массив ключей (полезной нагрузки) узла
    public BTreeNode? Parent { get; set; } // Ссылка на родителя
    public List<BTreeNode> Children { get; set; } // Массив дочерних узлов

    public BTreeNode(int value, BTreeNode? parent)
    {
        Leaf = false;
        Keys = [value];
        Parent = parent;
        Children = [];
    }
}

public static class BTreeTrace
{
    public static bool TraceSearch(BTreeNode? node, int value)
    {
        while (node != null)
        {
            var index = 0;
            while (index < node.Keys.Count && node.Keys[index] < value)
            {
                index++;
            }

            Console.WriteLine($"{string.Join(",", node.Keys)} {index}");
            if (index < node.Keys.Count && node.Keys[index] == value)
            {
                return true;
            }

            if (node.Leaf)
            {
                return false;
            }

            node = node.Children[index];
        }

        return false;
    }
}
