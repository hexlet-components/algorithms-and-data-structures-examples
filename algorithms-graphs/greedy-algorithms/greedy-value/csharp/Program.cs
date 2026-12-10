int[][] rows =
[
    [GreedyValue([10, 20, 30], [60, 100, 120], 50)],
    [100 + 120],
];
var output = string.Join("\n", rows.Select(row => string.Join(",", row)));
Console.WriteLine(output);
if (output != "160\n220")
{
    throw new Exception("Unexpected result");
}

static int GreedyValue(int[] weights, int[] values, int capacity)
{
    var total = 0;
    for (var i = 0; i < weights.Length; i++)
    {
        if (weights[i] <= capacity)
        {
            capacity -= weights[i];
            total += values[i];
        }
    }
    return total;
}
