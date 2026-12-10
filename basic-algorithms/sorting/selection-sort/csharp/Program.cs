int[] items = [2, 3, 4, 3, 1, 2, 4, 5, 1, 2];
App.SelectionSort(items);
Console.WriteLine($"[{string.Join(", ", items)}]");

public static class App
{
    public static void SelectionSort(int[] items)
    {
        for (var i = 0; i < items.Length - 1; i++)
        {
            var indexMin = i;
            for (var j = i + 1; j < items.Length; j++)
            {
                if (items[j] < items[indexMin])
                {
                    indexMin = j;
                }
            }

            var temporary = items[i];
            items[i] = items[indexMin];
            items[indexMin] = temporary;
        }
    }
}
