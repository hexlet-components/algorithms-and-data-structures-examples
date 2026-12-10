var lines = new List<string>();
var list = new DemoList();
list.Head = new DemoNode(10, null);
list.Tail = new DemoNode(20, list.Head);
list.Head.Next = list.Tail;
lines.Add(list.RemoveFirst().ToString());
lines.Add($"{list.Head.Value} {list.Tail.Value}");
if (list.Head.Previous != null)
{
    throw new Exception("previous");
}
lines.Add(list.RemoveFirst().ToString());
lines.Add(list.RemoveFirst().ToString());
lines.Add(list.Head == null && list.Tail == null ? "empty" : "broken");
Console.WriteLine(string.Join("\n", lines));

class DemoNode
{
    public int Value { get; set; }
    public DemoNode? Previous { get; set; }
    public DemoNode? Next { get; set; }

    public DemoNode(int value, DemoNode? previous)
    {
        Value = value;
        Previous = previous;
    }
}

class DemoList
{
    public DemoNode? Head { get; set; }
    public DemoNode? Tail { get; set; }

    public int RemoveFirst()
    {
        if (Head == null)
        {
            return -1;
        }
        var removed = Head;
        Head = removed.Next;
        if (Head == null)
        {
            Tail = null;
        }
        else
        {
            Head.Previous = null;
        }
        removed.Next = null;
        return removed.Value;
    }
}
