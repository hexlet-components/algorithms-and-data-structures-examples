var lines = new List<string>();
foreach (var sample in new[] { "([])", "([)]", "(", "" })
{
    lines.Add(Balanced(sample) ? "1" : "0");
}
Console.WriteLine(string.Join("\n", lines));

static bool Balanced(string text)
{
    var stack = new Stack<char>();
    var opening = "([{";
    var closing = ")]}";
    foreach (var character in text)
    {
        if (opening.Contains(character))
        {
            stack.Push(character);
        }
        else
        {
            var index = closing.IndexOf(character);
            if (index < 0 || stack.Count == 0 || stack.Pop() != opening[index])
            {
                return false;
            }
        }
    }
    return stack.Count == 0;
}
