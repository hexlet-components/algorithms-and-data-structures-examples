int[] items = [5, 20, 28, 32, 33, 39, 41, 44, 54, 55, 56, 58, 63, 64, 66, 76, 77, 86, 93, 96];
Console.WriteLine(App.SortedMinimum(items)); // 5

public static class App
{
    public static int SortedMinimum(int[] sortedItems)
    {
        return sortedItems[0];
    }
}
