int[][] rows =
[
    [DistanceRows("cat", "cut")],
    [DistanceRows("", "abc")],
    [DistanceRows("same", "same")],
];
var output = string.Join("\n", rows.Select(row => string.Join(",", row)));
Console.WriteLine(output);
if (output != "1\n3\n0")
{
    throw new Exception("Unexpected result");
}

static int DistanceRows(string source, string target)
{
    var previous = new int[target.Length + 1];
    for (var j = 0; j < previous.Length; j++)
    {
        previous[j] = j;
    }
    for (var i = 1; i <= source.Length; i++)
    {
        var current = new int[target.Length + 1];
        current[0] = i;
        for (var j = 1; j <= target.Length; j++)
        {
            var replace = previous[j - 1] + (source[i - 1] == target[j - 1] ? 0 : 1);
            current[j] = Math.Min(Math.Min(previous[j] + 1, current[j - 1] + 1), replace);
        }
        previous = current;
    }
    return previous[target.Length];
}
