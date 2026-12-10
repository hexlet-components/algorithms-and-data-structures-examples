Console.WriteLine(App.IsStopWord("вас") ? "true" : "false");
Console.WriteLine(App.IsStopWord("привет") ? "true" : "false");

public static class App
{
    private static readonly string[] StopWords =
    [
        "а",
        "без",
        "ближе",
        "браво",
        "бы",
        "вам",
        "вас",
        "весь",
        "во",
        "все",
        "всего",
        "вы",
    ];

    public static bool IsStopWord(string candidate)
    {
        // индекс первого элемента области поиска
        var first = 0;
        // индекс последнего элемента области поиска
        var last = StopWords.Length - 1;

        // пока область поиска не пуста
        while (first <= last)
        {
            // индекс среднего элемента области поиска
            var middle = (first + last) / 2;

            if (candidate == StopWords[middle])
            {
                // если нашли слово-кандидат, поиск завершается удачно
                return true;
            }

            if (string.CompareOrdinal(candidate, StopWords[middle]) < 0)
            {
                // если кандидат меньше, отбрасываем правую половину
                last = middle - 1;
            }
            else
            {
                // если кандидат больше, отбрасываем левую половину
                first = middle + 1;
            }
        }

        return false;
    }
}
