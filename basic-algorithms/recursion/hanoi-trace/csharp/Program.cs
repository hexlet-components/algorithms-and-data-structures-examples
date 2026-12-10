var lines = new List<string>();
HanoiTrace(2, 1, 2, lines);
Console.WriteLine(string.Join("\n", lines));

static void HanoiTrace(int height, int start, int to, List<string> trace)
{
    trace.Add($"enter {height} {start} {to}");
    if (height == 1)
    {
        trace.Add($"move {start} {to}");
    }
    else
    {
        var temporary = 6 - start - to;
        HanoiTrace(height - 1, start, temporary, trace);
        trace.Add($"move {start} {to}");
        HanoiTrace(height - 1, temporary, to, trace);
    }
    trace.Add($"leave {height} {start} {to}");
}
