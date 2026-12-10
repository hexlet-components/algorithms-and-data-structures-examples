int[][] matrix =
[
    [-1, 2, 7],
    [3, -1, 4],
    [5, 6, -1],
];
var bound = ReduceRows(matrix);
int[][] rows =
[
    [bound],
    matrix[0],
];
var output = string.Join("\n", rows.Select(row => string.Join(",", row)));
Console.WriteLine(output);
if (output != "10\n-1,0,5")
{
    throw new Exception("Unexpected result");
}

static int ReduceRows(int[][] matrix)
{
    var bound = 0;
    foreach (var row in matrix)
    {
        var minimum = int.MaxValue;
        foreach (var value in row)
        {
            if (value >= 0)
            {
                minimum = Math.Min(minimum, value);
            }
        }
        bound += minimum;
        for (var i = 0; i < row.Length; i++)
        {
            if (row[i] >= 0)
            {
                row[i] -= minimum;
            }
        }
    }
    return bound;
}
