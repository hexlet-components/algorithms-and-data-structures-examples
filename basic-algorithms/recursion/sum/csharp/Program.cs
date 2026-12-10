Console.WriteLine(App.Sum(100)); // 5050

public static class App
{
    public static int Sum(int n)
    {
        if (n == 1)
        {
            return 1;
        }

        return n + Sum(n - 1);
    }
}
