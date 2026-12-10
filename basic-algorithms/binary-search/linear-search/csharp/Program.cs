Console.WriteLine(App.IsStopWord("итого") ? "true" : "false");
Console.WriteLine(App.IsStopWord("привет") ? "true" : "false");

public static class App
{
    private static readonly string[] StopWords =
    [
        "ее",
        "на",
        "по",
        "со",
        "же",
        "браво",
        "всего",
        "я",
        "итого",
    ];

    public static bool IsStopWord(string candidate)
    {
        foreach (var word in StopWords)
        {
            if (word == candidate)
            {
                return true;
            }
        }

        return false;
    }
}
