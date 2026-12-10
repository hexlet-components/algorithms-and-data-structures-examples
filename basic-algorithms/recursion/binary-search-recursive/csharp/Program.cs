List<int> items = [-3, -1, 1, 3, 5, 7, 9, 11];
Console.WriteLine(App.BinarySearch(items, 100, 0, items.Count - 1)); // -1
Console.WriteLine(App.BinarySearch(items, -1, 0, items.Count - 1)); // 1
Console.WriteLine(App.BinarySearch(items, 7, 0, items.Count - 1)); // 5

public static class App
{
    public static int BinarySearch(List<int> items, int value, int left, int right)
    {
        if (left > right)
        {
            return -1;
        }

        var middle = (left + right) / 2;

        if (value == items[middle])
        {
            return middle;
        }

        if (value < items[middle])
        {
            return BinarySearch(items, value, left, middle - 1);
        }

        return BinarySearch(items, value, middle + 1, right);
    }
}
