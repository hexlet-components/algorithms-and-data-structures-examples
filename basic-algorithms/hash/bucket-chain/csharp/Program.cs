var lines = new List<string>();
var buckets = new DemoEntry?[4];
buckets[1] = new DemoEntry(1, "one", new DemoEntry(5, "five", new DemoEntry(9, "nine", null)));
foreach (var target in new[] { 5, 13, 2 })
{
    lines.Add(Lookup(buckets, target));
}
Console.WriteLine(string.Join("\n", lines));

static string Lookup(DemoEntry?[] buckets, int key)
{
    var current = buckets[key % buckets.Length];
    while (current != null)
    {
        if (current.Key == key)
        {
            return current.Value;
        }
        current = current.Next;
    }
    return "none";
}

class DemoEntry
{
    public int Key { get; set; }
    public string Value { get; set; }
    public DemoEntry? Next { get; set; }

    public DemoEntry(int key, string value, DemoEntry? next)
    {
        Key = key;
        Value = value;
        Next = next;
    }
}
