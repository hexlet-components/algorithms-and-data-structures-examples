Console.WriteLine(App.Palindrome("") ? "true" : "false"); // true
Console.WriteLine(App.Palindrome("a") ? "true" : "false"); // true
Console.WriteLine(App.Palindrome("ab") ? "true" : "false"); // false
Console.WriteLine(App.Palindrome("aha") ? "true" : "false"); // true
Console.WriteLine(App.Palindrome("abba") ? "true" : "false"); // true

public static class App
{
    public static bool Palindrome(string word)
    {
        for (var i = 0; i < word.Length / 2; i++)
        {
            if (word[i] != word[word.Length - 1 - i])
            {
                return false;
            }
        }

        return true;
    }
}
