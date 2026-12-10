List<int> items = [-3, -1, 1, 3, 5, 7, 9, 11];
Console.WriteLine(App.BinarySearch(items, 100)); // -1
Console.WriteLine(App.BinarySearch(items, -1)); // 1
Console.WriteLine(App.BinarySearch(items, 7)); // 5

public static class App
{
    public static int BinarySearch(List<int> items, int value)
    {
        var left = 0;
        var right = items.Count - 1;

        while (left <= right)
        {
            var middle = (left + right) / 2;

            if (value == items[middle])
            {
                return middle;
            }

            if (value < items[middle])
            {
                right = middle - 1;
            }
            else
            {
                left = middle + 1;
            }
        }

        return -1;
    }
}
