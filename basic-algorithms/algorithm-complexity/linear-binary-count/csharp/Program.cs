var lines = new List<string>();
foreach (var size in new[] { 8, 16, 32 })
{
    var items = new int[size];
    for (var i = 0; i < size; i++)
    {
        items[i] = i;
    }
    lines.Add($"{size} {LinearCount(items, size)} {BinaryCount(items, size)}");
}
Console.WriteLine(string.Join("\n", lines));

static int LinearCount(int[] items, int target)
{
    var checks = 0;
    foreach (var value in items)
    {
        checks++;
        if (value == target)
        {
            break;
        }
    }
    return checks;
}

static int BinaryCount(int[] items, int target)
{
    int first = 0,
        last = items.Length - 1,
        checks = 0;
    while (first <= last)
    {
        var middle = first + (last - first) / 2;
        checks++;
        if (items[middle] == target)
        {
            break;
        }
        if (items[middle] < target)
        {
            first = middle + 1;
        }
        else
        {
            last = middle - 1;
        }
    }
    return checks;
}
