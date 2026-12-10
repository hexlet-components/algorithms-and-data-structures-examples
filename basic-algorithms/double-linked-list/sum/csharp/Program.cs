Console.WriteLine(App.Sum([1, 2, 3, 4])); // => 10

public static class App
{
    public static int Sum(IEnumerable<object> items)
    {
        var result = 0;
        foreach (var item in items)
        {
            result += (int)item;
        }
        return result;
    }
}
