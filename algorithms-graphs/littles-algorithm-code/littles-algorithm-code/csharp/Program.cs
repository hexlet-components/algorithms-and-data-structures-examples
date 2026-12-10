double[][] matrix =
[
    [double.PositiveInfinity, 27, 43, 16, 30, 26],
    [7, double.PositiveInfinity, 16, 1, 30, 25],
    [20, 13, double.PositiveInfinity, 35, 5, 0],
    [21, 16, 25, double.PositiveInfinity, 18, 18],
    [12, 46, 27, 48, double.PositiveInfinity, 5],
    [23, 5, 5, 9, 5, double.PositiveInfinity],
];

var record = LittleAlgorithm.Little(matrix)!;
Console.WriteLine(record.Bound); // 63
Console.WriteLine(string.Join(" ", record.Route.Select(edge => $"{edge[0]}-{edge[1]}"))); // 0-3 1-0 4-5 2-4 3-2 5-1

public class Node
{
    public double[][] Matrix { get; }
    public double Bound { get; set; }
    public List<int[]> Route { get; }

    public Node(double[][] matrix, double bound, List<int[]> route)
    {
        Matrix = matrix;
        Bound = bound;
        Route = route;
    }

    public static double[][] CloneMatrix(double[][] matrix)
    {
        var clone = new double[matrix.Length][];

        for (var row = 0; row < matrix.Length; row++)
        {
            clone[row] = (double[])matrix[row].Clone();
        }

        return clone;
    }

    public static double SumFinites(double[] values)
    {
        return values.Where(double.IsFinite).Sum();
    }

    public static double[] RowMins(double[][] matrix)
    {
        var mins = new double[matrix.Length];

        for (var row = 0; row < matrix.Length; row++)
        {
            mins[row] = matrix[row].Min();
        }

        return mins;
    }

    public static double[] ColumnMins(double[][] matrix)
    {
        var mins = new double[matrix.Length];

        for (var column = 0; column < matrix.Length; column++)
        {
            mins[column] = matrix[0][column];

            for (var row = 0; row < matrix.Length; row++)
            {
                mins[column] = Math.Min(mins[column], matrix[row][column]);
            }
        }

        return mins;
    }

    public static void ReduceRows(double[][] matrix, double[] mins)
    {
        for (var row = 0; row < matrix.Length; row++)
        {
            if (!double.IsFinite(mins[row]))
            {
                continue;
            }

            for (var column = 0; column < matrix.Length; column++)
            {
                matrix[row][column] -= mins[row];
            }
        }
    }

    public static void ReduceColumns(double[][] matrix, double[] mins)
    {
        for (var row = 0; row < matrix.Length; row++)
        {
            for (var column = 0; column < matrix.Length; column++)
            {
                if (double.IsFinite(mins[column]))
                {
                    matrix[row][column] -= mins[column];
                }
            }
        }
    }

    public static double Reduce(double[][] matrix)
    {
        var rowMins = RowMins(matrix);
        ReduceRows(matrix, rowMins);

        var columnMins = ColumnMins(matrix);
        ReduceColumns(matrix, columnMins);

        return SumFinites(rowMins) + SumFinites(columnMins);
    }

    public double[]? CellWithMaxPenalty()
    {
        var maxPenalty = double.NegativeInfinity;
        double[]? cell = null;
        var size = Matrix.Length;

        for (var row = 0; row < size; row++)
        {
            for (var column = 0; column < size; column++)
            {
                if (Matrix[row][column] != 0)
                {
                    continue;
                }

                var rowMin = double.PositiveInfinity;
                var columnMin = double.PositiveInfinity;

                for (var i = 0; i < size; i++)
                {
                    if (double.IsFinite(Matrix[row][i]) && i != column)
                    {
                        rowMin = Math.Min(rowMin, Matrix[row][i]);
                    }

                    if (double.IsFinite(Matrix[i][column]) && i != row)
                    {
                        columnMin = Math.Min(columnMin, Matrix[i][column]);
                    }
                }

                var penalty = rowMin + columnMin;

                if (maxPenalty < penalty)
                {
                    maxPenalty = penalty;
                    cell = [row, column, maxPenalty];
                }
            }
        }

        return cell;
    }
}

public static class LittleAlgorithm
{
    static int FindNextStartCity(List<int[]> edges, int startCity)
    {
        for (var i = 0; i < edges.Count; i++)
        {
            if (edges[i][1] == startCity)
            {
                return i;
            }
        }

        return -1;
    }

    static int FindNextEndCity(List<int[]> edges, int endCity)
    {
        for (var i = 0; i < edges.Count; i++)
        {
            if (edges[i][0] == endCity)
            {
                return i;
            }
        }

        return -1;
    }

    static List<int[]> GetCloseEdges(List<int[]> route)
    {
        List<int[]> result = [];
        List<int[]> edges = [.. route];

        while (edges.Count > 0)
        {
            var length = 1;
            var startCity = edges[0][0];
            var endCity = edges[0][1];
            edges.RemoveAt(0);

            var index = FindNextStartCity(edges, startCity);

            while (index != -1)
            {
                length += 1;
                startCity = edges[index][0];
                edges.RemoveAt(index);
                index = FindNextStartCity(edges, startCity);
            }

            index = FindNextEndCity(edges, endCity);

            while (index != -1)
            {
                length += 1;
                endCity = edges[index][1];
                edges.RemoveAt(index);
                index = FindNextEndCity(edges, endCity);
            }

            if (length >= 2)
            {
                result.Add([endCity, startCity]);
            }
        }

        return result;
    }

    static List<Node> MakeChildren(Node minNode)
    {
        var cell = minNode.CellWithMaxPenalty()!;
        var row = (int)cell[0];
        var column = (int)cell[1];
        var leftPenalty = cell[2];

        var leftMatrix = Node.CloneMatrix(minNode.Matrix);
        leftMatrix[row][column] = double.PositiveInfinity;
        Node.Reduce(leftMatrix);
        var leftChild = new Node(leftMatrix, minNode.Bound + leftPenalty, [.. minNode.Route]);

        var rightMatrix = Node.CloneMatrix(minNode.Matrix);
        rightMatrix[column][row] = double.PositiveInfinity;

        for (var i = 0; i < rightMatrix.Length; i++)
        {
            rightMatrix[row][i] = double.PositiveInfinity;
            rightMatrix[i][column] = double.PositiveInfinity;
        }

        List<int[]> rightRoute = [.. minNode.Route, [row, column]];

        foreach (var edge in GetCloseEdges(rightRoute))
        {
            rightMatrix[edge[0]][edge[1]] = double.PositiveInfinity;
        }

        var rightPenalty = Node.Reduce(rightMatrix);
        var rightChild = new Node(rightMatrix, minNode.Bound + rightPenalty, rightRoute);

        return [leftChild, rightChild];
    }

    public static Node? Little(double[][] matrix)
    {
        var rootMatrix = Node.CloneMatrix(matrix);
        var minBound = Node.Reduce(rootMatrix);
        List<Node> priorityQueue = [new Node(rootMatrix, minBound, [])];
        Node? record = null;

        while (priorityQueue.Count > 0)
        {
            var minIndex = 0;

            for (var i = 0; i < priorityQueue.Count; i++)
            {
                if (priorityQueue[i].Bound < priorityQueue[minIndex].Bound)
                {
                    minIndex = i;
                }
            }

            var minNode = priorityQueue[minIndex];
            priorityQueue.RemoveAt(minIndex);

            if (record != null && record.Bound <= minNode.Bound)
            {
                break;
            }

            if (minNode.Route.Count == matrix.Length - 2)
            {
                for (var row = 0; row < matrix.Length; row++)
                {
                    for (var column = 0; column < matrix.Length; column++)
                    {
                        if (double.IsFinite(minNode.Matrix[row][column]))
                        {
                            minNode.Bound += minNode.Matrix[row][column];
                            minNode.Route.Add([row, column]);
                        }
                    }
                }

                if (record == null || record.Bound > minNode.Bound)
                {
                    record = minNode;
                }

                continue;
            }

            priorityQueue.AddRange(MakeChildren(minNode));
        }

        return record;
    }
}
