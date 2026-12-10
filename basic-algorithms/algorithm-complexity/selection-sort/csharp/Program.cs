int[] items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28];

App.SelectionSort(items);
Console.WriteLine(string.Join(" ", items));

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
