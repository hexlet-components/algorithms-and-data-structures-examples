int[][] matrix =
[
    [0, 4, -1],
    [-1, 0, 3],
    [-1, -1, 0],
];
int[][] rows =
[
    [PathCost(matrix, [0, 1, 2])],
    [PathCost(matrix, [2, 1, 0])],
];
var output = string.Join("\n", rows.Select(row => string.Join(",", row)));
Console.WriteLine(output);
if (output != "7\n-1")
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
