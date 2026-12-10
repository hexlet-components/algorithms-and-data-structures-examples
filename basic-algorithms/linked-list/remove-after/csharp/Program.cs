var lines = new List<string>();
var head = new DemoNode(10, new DemoNode(20, new DemoNode(30, null)));
var removed = RemoveAfter(head);
lines.Add(removed!.Value.ToString());
lines.Add($"{head.Value} {head.Next!.Value}");
lines.Add(removed.Next == null ? "detached" : "linked");
lines.Add(RemoveAfter(head.Next) == null ? "none" : "removed");
Console.WriteLine(string.Join("\n", lines));

static DemoNode? RemoveAfter(DemoNode previous)
{
    var removed = previous.Next;
    if (removed == null)
    {
        return null;
    }
    previous.Next = removed.Next;
    removed.Next = null;
    return removed;
}

class DemoNode
{
    public int Value { get; set; }
    public DemoNode? Next { get; set; }

    public DemoNode(int value, DemoNode? next)
    {
        Value = value;
        Next = next;
    }
}
