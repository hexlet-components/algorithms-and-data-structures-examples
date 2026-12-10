Console.WriteLine(Lev.FastDistance("вход", "вдох")); // 2
Console.WriteLine(Lev.FastDistance("ввход", "выдох")); // 3
Console.WriteLine(Lev.FastDistance("муха", "слон")); // 4

public static partial class Lev
{
    public static int FastDistance(string word1, string word2)
    {
        return FastRecursive(word1, word2, 0, 0, []);
    }

    public static int FastRecursive(
        string word1,
        string word2,
        int index1,
        int index2,
        Dictionary<string, int> cache
    )
    {
        if (index1 == word1.Length && index2 == word2.Length)
        {
            return 0;
        }

        var key = $"{index1}:{index2}";

        if (cache.TryGetValue(key, out var cached))
        {
            return cached;
        }

        List<int> subDistances = [];

        if (index1 < word1.Length && index2 < word2.Length)
        {
            if (word1[index1] == word2[index2])
            {
                subDistances.Add(FastRecursive(word1, word2, index1 + 1, index2 + 1, cache));
            }
            else
            {
                subDistances.Add(1 + FastRecursive(word1, word2, index1 + 1, index2 + 1, cache));
            }
        }

        if (index1 < word1.Length)
        {
            subDistances.Add(1 + FastRecursive(word1, word2, index1 + 1, index2, cache));
        }

        if (index2 < word2.Length)
        {
            subDistances.Add(1 + FastRecursive(word1, word2, index1, index2 + 1, cache));
        }

        cache[key] = subDistances.Min();

        return cache[key];
    }
}
