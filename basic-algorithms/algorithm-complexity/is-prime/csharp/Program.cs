Console.WriteLine(App.IsPrime(1) ? "true" : "false"); // false
Console.WriteLine(App.IsPrime(2) ? "true" : "false"); // true
Console.WriteLine(App.IsPrime(15) ? "true" : "false"); // false
Console.WriteLine(App.IsPrime(17) ? "true" : "false"); // true
Console.WriteLine(App.IsPrime(97) ? "true" : "false"); // true

public static class App
{
    public static bool IsPrime(int n)
    {
        if (n < 2)
        {
            return false;
        }

        for (var i = 2; i < n; i++)
        {
            if (n % i == 0)
            {
                return false;
            }
        }

        return true;
    }
}
