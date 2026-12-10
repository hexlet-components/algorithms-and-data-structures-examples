Console.WriteLine(Lev.Levenstein("вход", "вдох")); // 2
Console.WriteLine(Lev.Levenstein("ввход", "выдох")); // 3
Console.WriteLine(Lev.Levenstein("муха", "слон")); // 4

public static partial class Lev
{
    public static int Levenstein(string word1, string word2)
    {
        var matrix = new int[word1.Length + 1, word2.Length + 1];

        for (var i = 0; i <= word2.Length; i++)
        {
            matrix[0, i] = i;
        }

        for (var i = 1; i <= word1.Length; i++)
        {
            matrix[i, 0] = i;
        }

        for (var i = 1; i <= word1.Length; i++)
        {
            for (var j = 1; j <= word2.Length; j++)
            {
                var ins = 1 + matrix[i, j - 1];
                var del = 1 + matrix[i - 1, j];
                var sub = matrix[i - 1, j - 1];

                if (word1[i - 1] != word2[j - 1])
                {
                    sub += 1;
                }

                matrix[i, j] = Math.Min(ins, Math.Min(del, sub));
            }
        }

        return matrix[word1.Length, word2.Length];
    }
}
