var root = new BinaryTreeNode(8, null);
root.Left = new BinaryTreeNode(3, root);
root.Right = new BinaryTreeNode(10, root);
root.Left.Left = new BinaryTreeNode(1, root.Left);
root.Left.Right = new BinaryTreeNode(6, root.Left);

Console.WriteLine("recursive");
root.TraverseRecursive(root);
Console.WriteLine("stack");
root.TraverseWithStack();
Console.WriteLine("queue");
root.TraverseWithQueue();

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

    public void TraverseRecursive(BinaryTreeNode? node)
    {
        if (node == null)
        {
            return;
        }

        Console.WriteLine($"node = {node.Value}");

        TraverseRecursive(node.Left);
        TraverseRecursive(node.Right);
    }

    public void TraverseWithStack()
    {
        var stack = new Stack<BinaryTreeNode>();
        stack.Push(this);

        while (stack.Count > 0)
        {
            var currentNode = stack.Pop();

            Console.WriteLine($"node = {currentNode.Value}");

            if (currentNode.Right != null)
            {
                stack.Push(currentNode.Right);
            }

            if (currentNode.Left != null)
            {
                stack.Push(currentNode.Left);
            }
        }
    }

    public void TraverseWithQueue()
    {
        var queue = new Queue<BinaryTreeNode>();
        queue.Enqueue(this);

        while (queue.Count > 0)
        {
            var currentNode = queue.Dequeue();

            Console.WriteLine($"node = {currentNode.Value}");

            if (currentNode.Left != null)
            {
                queue.Enqueue(currentNode.Left);
            }

            if (currentNode.Right != null)
            {
                queue.Enqueue(currentNode.Right);
            }
        }
    }
}
