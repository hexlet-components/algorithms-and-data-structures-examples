int[][] matrix =
[
    [0, 10, 15, 20],
    [10, 0, 35, 25],
    [15, 35, 0, 30],
    [20, 25, 30, 0],
];
int[][] rows =
[
    [PathCost(matrix, [0, 1, 2, 3, 0])],
    [PathCost(matrix, [0, 1, 3, 2, 0])],
    [PathCost(matrix, [0, 1, 3, 2])],
];
var output = string.Join("\n", rows.Select(row => string.Join(",", row)));
Console.WriteLine(output);
if (output != "95\n80\n65")
{
    throw new Exception("Unexpected result");
}

static int PathCost(int[][] matrix, int[] path)
{
    var total = 0;
    for (var i = 1; i < path.Length; i++)
    {
        var weight = matrix[path[i - 1]][path[i]];
        if (weight < 0)
        {
            return -1;
        }
        total += weight;
    }
    return total;
}
