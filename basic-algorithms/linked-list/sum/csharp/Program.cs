Console.WriteLine(App.Sum([1, 2, 3, 4])); // 10

public static class App
{
    public static int Sum(int[] items)
    {
        var result = 0;

        for (var i = 0; i < items.Length; i++)
        {
            result = result + items[i];
        }

        return result;
    }
}
