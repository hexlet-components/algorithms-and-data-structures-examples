var root = new BTreeNode(20, null);
root.Keys = [20, 40];
foreach (var keys in new[] { new[] { 5, 10 }, new[] { 25, 30 }, new[] { 45, 50 } })
{
    var child = new BTreeNode(keys[0], root);
    child.Keys = [.. keys];
    child.Leaf = true;
    root.Children.Add(child);
}
foreach (var value in new[] { 20, 30, 35, 1, 50, 60 })
{
    Console.WriteLine(root.FindNode(value) != null ? 1 : 0);
}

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

    public BTreeNode? FindNode(int value)
    {
        BTreeNode? node = this;
        while (node != null) // Проходимся по всем узлам
        {
            BTreeNode? nextNode = null;

            for (var i = 0; i < node.Keys.Count; i++) // Проверяем ключи
            {
                if (value == node.Keys[i])
                {
                    return node;
                }

                if (value < node.Keys[i])
                {
                    if (node.Leaf || i >= node.Children.Count)
                    {
                        return null;
                    }

                    nextNode = node.Children[i];

                    break;
                }

                if (i == node.Keys.Count - 1 && !node.Leaf)
                {
                    if (i + 1 >= node.Children.Count)
                    {
                        return null;
                    }

                    nextNode = node.Children[i + 1];
                }
            }

            node = nextNode;
        }

        return null;
    }
}
