int[] items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28];
Console.WriteLine(App.Average(items)); // 54.3

public static class App
{
    public static double Average(int[] items)
    {
        double sum = 0;

        for (var i = 0; i < items.Length; i++)
        {
            sum = sum + items[i];
        }

        return sum / items.Length;
    }
}
