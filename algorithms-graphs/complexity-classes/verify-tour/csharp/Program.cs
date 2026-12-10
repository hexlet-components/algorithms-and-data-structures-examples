int[][] matrix =
[
    [0, 10, 15, 20],
    [10, 0, 35, 25],
    [15, 35, 0, 30],
    [20, 25, 30, 0],
];
int[][] rows =
[
    [VerifyTour(matrix, [0, 1, 3, 2, 0], 80) ? 1 : 0],
    [VerifyTour(matrix, [0, 1, 3, 2, 0], 79) ? 1 : 0],
    [VerifyTour(matrix, [0, 1, 0, 2, 0], 80) ? 1 : 0],
];
var output = string.Join("\n", rows.Select(row => string.Join(",", row)));
Console.WriteLine(output);
if (output != "1\n0\n0")
{
    throw new Exception("Unexpected result");
}

static bool VerifyTour(int[][] matrix, int[] tour, int limit)
{
    var n = matrix.Length;
    if (tour.Length != n + 1 || tour[0] != tour[n])
    {
        return false;
    }
    var seen = new bool[n];
    var total = 0;
    for (var i = 0; i < n; i++)
    {
        var fromVertex = tour[i];
        var toVertex = tour[i + 1];
        if (fromVertex < 0 || fromVertex >= n || toVertex < 0 || toVertex >= n || seen[fromVertex])
        {
            return false;
        }
        seen[fromVertex] = true;
        if (matrix[fromVertex][toVertex] < 0)
        {
            return false;
        }
        total += matrix[fromVertex][toVertex];
    }
    return total <= limit;
}
