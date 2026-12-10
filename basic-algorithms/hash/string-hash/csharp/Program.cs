Console.WriteLine(App.Hash("Мадрид")); // 792876
Console.WriteLine(App.Hash("Москва")); // 399671
Console.WriteLine(App.Hash("Минск")); // 857356

public static class App
{
    public static int Hash(string s)
    {
        var k = 65537L;
        var m = (int)Math.Pow(2, 20);

        var result = 0L;
        var power = 1L;

        for (var i = 0; i < s.Length; i++)
        {
            result = (result + power * s[i]) % m;
            power = (power * k) % m;
        }

        return (int)result;
    }
}
