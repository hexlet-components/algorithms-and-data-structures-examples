int[][] rows =
[
    [Priority(0, 1, 2, 2, 2)],
    [Priority(1, 2, 3, 2, 2)],
];
var output = string.Join("\n", rows.Select(row => string.Join(",", row)));
Console.WriteLine(output);
if (output != "5\n4")
{
    throw new Exception("Unexpected result");
}

static int Priority(int row, int column, int elapsed, int goalRow, int goalColumn)
{
    var remaining = Math.Abs(row - goalRow) + Math.Abs(column - goalColumn);
    return elapsed + remaining;
}
