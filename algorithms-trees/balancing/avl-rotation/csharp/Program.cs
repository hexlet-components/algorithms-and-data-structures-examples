var root = new AvlTreeNode(40, null);
root.Left = new AvlTreeNode(20, root);
root.Right = new AvlTreeNode(50, root);
root.Left.Left = new AvlTreeNode(10, root.Left);
root.Left.Right = new AvlTreeNode(30, root.Left);
root.Left.Left.Left = new AvlTreeNode(5, root.Left.Left);

AvlRotation.UpdateNode(root.Left.Left);
AvlRotation.UpdateNode(root.Left);
AvlRotation.UpdateNode(root);
Console.WriteLine($"{root.Value} {root.BalanceFactor}");

root = AvlRotation.RotateRight(root);
Console.WriteLine($"{root.Value} {root.BalanceFactor}");

// после вращения узел 30 стал левым потомком узла 40
var moved = root.Right!.Left!;
Console.WriteLine($"{moved.Value} {moved.Parent!.Value}");

public class AvlTreeNode
{
    public AvlTreeNode? Left { get; set; } // ссылка на левый дочерний узел
    public AvlTreeNode? Right { get; set; } // ссылка на правый дочерний
    public int BalanceFactor { get; set; } // показатель сбалансированности
    public int Height { get; set; } = 1; // высота поддерева с единственным узлом
    public AvlTreeNode? Parent { get; set; } // ссылка на родителя
    public int Value { get; set; } // полезная нагрузка

    public AvlTreeNode(int value, AvlTreeNode? parent)
    {
        Parent = parent;
        Value = value;
    }
}

public static class AvlRotation
{
    public static int Height(AvlTreeNode? node)
    {
        return node == null ? 0 : node.Height;
    }

    public static void UpdateNode(AvlTreeNode node)
    {
        node.Height = 1 + Math.Max(Height(node.Left), Height(node.Right));
        node.BalanceFactor = Height(node.Left) - Height(node.Right);
    }

    public static AvlTreeNode RotateRight(AvlTreeNode node)
    {
        var pivot = node.Left!;
        var parent = node.Parent;
        node.Left = pivot.Right;
        if (node.Left != null)
        {
            node.Left.Parent = node;
        }

        pivot.Right = node;
        pivot.Parent = parent;
        node.Parent = pivot;

        if (parent != null)
        {
            if (parent.Left == node)
            {
                parent.Left = pivot;
            }
            else
            {
                parent.Right = pivot;
            }
        }

        UpdateNode(node);
        UpdateNode(pivot);
        return pivot;
    }
}
