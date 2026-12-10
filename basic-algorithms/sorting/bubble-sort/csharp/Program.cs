int[] items = [2, 3, 4, 3, 1, 2, 4, 5, 1, 2];
App.BubbleSort(items);
Console.WriteLine($"[{string.Join(", ", items)}]");

// => [1, 1, 2, 2, 2, 3, 3, 4, 4, 5]

public static class App
{
    public static void BubbleSort(int[] items)
    {
        for (var limit = items.Length - 1; limit > 0; limit--)
        {
            for (var i = 0; i < limit; i++)
            {
                if (items[i] > items[i + 1])
                {
                    var temporary = items[i];
                    items[i] = items[i + 1];
                    items[i + 1] = temporary;
                }
            }
        }
    }
}
