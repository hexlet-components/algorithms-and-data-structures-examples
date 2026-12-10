Console.WriteLine(Lev.Distance("вход", "вдох")); // 2
Console.WriteLine(Lev.Distance("ввход", "выдох")); // 3
Console.WriteLine(Lev.Distance("муха", "слон")); // 4

public static class Lev
{
    public static int Distance(string word1, string word2)
    {
        return Recursive(word1, word2, 0, 0);
    }

    public static int Recursive(string word1, string word2, int index1, int index2)
    {
        if (index1 == word1.Length && index2 == word2.Length)
        {
            return 0;
        }

        List<int> subDistances = [];

        // Комментарии с вопросом — это конструкции с `if`
        // Алгоритм проверяет, можно ли сделать замену, вставку или удаление
        // Если можно, то код выполняется

        // Замена?
        if (index1 < word1.Length && index2 < word2.Length)
        {
            if (word1[index1] == word2[index2])
            {
                subDistances.Add(Recursive(word1, word2, index1 + 1, index2 + 1));
            }
            else
            {
                subDistances.Add(1 + Recursive(word1, word2, index1 + 1, index2 + 1));
            }
        }

        // Удаление?
        if (index1 < word1.Length)
        {
            subDistances.Add(1 + Recursive(word1, word2, index1 + 1, index2));
        }

        // Вставка?
        if (index2 < word2.Length)
        {
            subDistances.Add(1 + Recursive(word1, word2, index1, index2 + 1));
        }

        return subDistances.Min();
    }
}
