var lines = new List<string>();
foreach (var values in new int[][] { [1, 2, 3, 4], [4, 3, 2, 1], [2, 1, 2, 1] })
{
    lines.Add(BubbleCount(values).ToString());
}
Console.WriteLine(string.Join("\n", lines));

static int BubbleCount(int[] items)
{
    var comparisons = 0;
    for (var end = items.Length - 1; end > 0; end--)
    {
        var swapped = false;
        for (var i = 0; i < end; i++)
        {
            comparisons++;
            if (items[i] > items[i + 1])
            {
                var temporary = items[i];
                items[i] = items[i + 1];
                items[i + 1] = temporary;
                swapped = true;
            }
        }
        if (!swapped)
        {
            break;
        }
    }
    return comparisons;
}
