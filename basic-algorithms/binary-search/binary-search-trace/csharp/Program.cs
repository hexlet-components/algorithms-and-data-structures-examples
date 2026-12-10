var lines = new List<string>();
string[] items = ["ant", "bee", "cat", "dog", "fox"];
lines.Add(TraceSearch(items, "dog", lines).ToString());
lines.Add(TraceSearch(items, "cow", lines).ToString());
lines.Add(TraceSearch([], "dog", lines).ToString());
Console.WriteLine(string.Join("\n", lines));

static int TraceSearch(string[] items, string target, List<string> trace)
{
    var first = 0;
    var last = items.Length - 1;
    while (first <= last)
    {
        var middle = first + (last - first) / 2;
        trace.Add($"{first} {last} {middle} {items[middle]}");
        if (items[middle] == target)
        {
            return middle;
        }
        if (string.CompareOrdinal(items[middle], target) < 0)
        {
            first = middle + 1;
        }
        else
        {
            last = middle - 1;
        }
    }
    return -1;
}
