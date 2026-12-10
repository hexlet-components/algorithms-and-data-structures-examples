var root = new BinaryTreeNode("A", null);
root.Child1 = new BinaryTreeNode("B", root);
root.Child2 = new BinaryTreeNode("C", root);
root.Child1.Child1 = new BinaryTreeNode("D", root.Child1);
root.Child1.Child2 = new BinaryTreeNode("E", root.Child1);

var path = new List<string>();
var node = root.Child1.Child2;
while (node != null)
{
    path.Add(node.Value!.ToString()!);
    node = node.Parent;
}
Console.WriteLine(string.Join(" ", path));

public class BinaryTreeNode
{
    public BinaryTreeNode? Child1 { get; set; }
    public BinaryTreeNode? Child2 { get; set; }
    public BinaryTreeNode? Parent { get; set; }
    public object? Value { get; set; }

    public BinaryTreeNode(object? value, BinaryTreeNode? parent)
    {
        Parent = parent;
        Value = value;
    }
}
