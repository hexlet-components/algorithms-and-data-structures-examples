App.Hanoi(4, 1, 2);

// => с 1 на 3
// => с 1 на 2
// => с 3 на 2
// => с 1 на 3
// => с 2 на 1
// => с 2 на 3
// => с 1 на 3
// => с 1 на 2
// => с 3 на 2
// => с 3 на 1
// => с 2 на 1
// => с 3 на 2
// => с 1 на 3
// => с 1 на 2
// => с 3 на 2

public static class App
{
    public static void Hanoi(int height, int from, int to)
    {
        if (height == 1)
        {
            Console.WriteLine($"с {from} на {to}");
            return;
        }

        var temporary = 6 - from - to;
        Hanoi(height - 1, from, temporary);
        Console.WriteLine($"с {from} на {to}");
        Hanoi(height - 1, temporary, to);
    }
}
