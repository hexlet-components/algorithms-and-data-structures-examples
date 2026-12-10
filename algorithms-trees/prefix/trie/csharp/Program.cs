var trie = new Trie('\0', null);
trie.Insert("car");
trie.Insert("cart");
Console.WriteLine(trie.FindPrefix("ca")!.GetWord());
Console.WriteLine(trie.FindPrefix("car")!.GetWord());
Console.WriteLine(
    $"{Flag(trie.Contains("ca"))} {Flag(trie.Contains("car"))} {Flag(trie.Contains("cart"))}"
);
trie.Remove("car");
trie.Remove("dog");
Console.WriteLine($"{Flag(trie.Contains("car"))} {Flag(trie.Contains("cart"))}");
Console.WriteLine(trie.FindPrefix("cart")!.GetWord());

static int Flag(bool value)
{
    return value ? 1 : 0;
}

public class Trie
{
    public char Key { get; }
    public Dictionary<char, Trie> Children { get; }
    public Trie? Parent { get; }
    public bool End { get; set; }

    public Trie(char key, Trie? parent)
    {
        Key = key;
        Children = new Dictionary<char, Trie>();
        Parent = parent;
        End = false;
    }

    public string GetWord()
    {
        var output = "";
        var node = this;
        while (node.Parent != null)
        {
            output = node.Key + output;
            node = node.Parent;
        }

        return output;
    }

    public bool Contains(string word)
    {
        var node = this;
        foreach (var ch in word)
        {
            if (node.Children.ContainsKey(ch))
            {
                node = node.Children[ch];
            }
            else
            {
                return false;
            }
        }

        return node.End;
    }

    public void Insert(string word)
    {
        var node = this;
        for (var i = 0; i < word.Length; i++)
        {
            var ch = word[i];
            if (!node.Children.ContainsKey(ch))
            {
                node.Children[ch] = new Trie(ch, node);
            }

            node = node.Children[ch];
            if (i == word.Length - 1)
            {
                node.End = true;
            }
        }
    }

    public void Remove(string word)
    {
        RemoveWord(this, word, 0);
    }

    private bool RemoveWord(Trie node, string word, int index)
    {
        if (index == word.Length)
        {
            if (!node.End)
            {
                return false;
            }

            node.End = false;

            // ветку отдаём родителю на удаление только если она опустела:
            // иначе с коротким словом пропадут и более длинные
            return node.Children.Count == 0;
        }

        var ch = word[index];
        if (!node.Children.ContainsKey(ch))
        {
            return false;
        }

        if (RemoveWord(node.Children[ch], word, index + 1))
        {
            node.Children.Remove(ch);
            return !node.End && node.Children.Count == 0;
        }

        return false;
    }

    public Trie? FindPrefix(string prefix)
    {
        var node = this;
        foreach (var ch in prefix)
        {
            if (!node.Children.ContainsKey(ch))
            {
                return null;
            }

            node = node.Children[ch];
        }

        return node;
    }
}
