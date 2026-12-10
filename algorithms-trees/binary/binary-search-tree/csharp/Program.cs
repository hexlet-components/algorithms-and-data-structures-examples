var root = new BinaryTreeNode(8, null);
foreach (var value in new[] { 3, 10, 1, 6, 14, 4, 7, 13 })
{
    root.InsertNode(value);
}

PrintFind(root, 6);
PrintFind(root, 5);
PrintFind(root, 13);

Console.WriteLine("remove 3");
root.RemoveNode(3);
PrintFind(root, 3);
PrintFind(root, 4);
PrintFind(root, 1);
PrintFind(root, 6);

Console.WriteLine("remove 10");
root.RemoveNode(10);
PrintFind(root, 10);
PrintFind(root, 14);
PrintFind(root, 13);

static void PrintFind(BinaryTreeNode root, int value)
{
    var node = root.FindNode(value);
    Console.WriteLine($"find {value} {(node == null ? "null" : node.Value)}");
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

    public BinaryTreeNode? FindNode(int value)
    {
        BinaryTreeNode? node = this;
        while (node != null)
        {
            if (value == node.Value)
            {
                return node;
            }

            if (value < node.Value)
            {
                node = node.Left;
            }
            else
            {
                node = node.Right;
            }
        }

        return null;
    }

    public void InsertNode(int value)
    {
        InsertNode(value, this);
    }

    private void InsertNode(int value, BinaryTreeNode parentNode)
    {
        if (value < parentNode.Value)
        {
            if (parentNode.Left == null)
            {
                parentNode.Left = new BinaryTreeNode(value, parentNode);
            }
            else
            {
                InsertNode(value, parentNode.Left);
            }
        }

        if (value > parentNode.Value)
        {
            if (parentNode.Right == null)
            {
                parentNode.Right = new BinaryTreeNode(value, parentNode);
            }
            else
            {
                InsertNode(value, parentNode.Right);
            }
        }
    }

    public BinaryTreeNode? RemoveNode(int value)
    {
        return RemoveNode(value, this);
    }

    private BinaryTreeNode? RemoveNode(int value, BinaryTreeNode? node)
    {
        if (node == null)
        {
            return null;
        }

        if (value < node.Value)
        {
            node.Left = RemoveNode(value, node.Left);

            return node;
        }

        if (value > node.Value)
        {
            node.Right = RemoveNode(value, node.Right);

            return node;
        }

        if (node.Left == null)
        {
            return node.Right;
        }

        if (node.Right == null)
        {
            return node.Left;
        }

        var original = node;
        node = node.Right;
        while (node.Left != null)
        {
            node = node.Left;
        }

        node.Right = RemoveMin(original.Right);
        node.Left = original.Left;

        return node;
    }

    // из правого поддерева убирается тот самый минимальный узел, который встал
    // на место удалённого: иначе он остаётся ссылкой сам на себя
    private BinaryTreeNode? RemoveMin(BinaryTreeNode node)
    {
        if (node.Left == null)
        {
            return node.Right;
        }

        node.Left = RemoveMin(node.Left);

        return node;
    }
}
