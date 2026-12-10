int[][] map =
[
    [1, 1, 2, 2, 2, 2, 2, 2, 2, 1],
    [1, 1, 2, 2, 2, 2, 2, 2, 2, 1],
    [1, 1, 1, 999, 999, 999, 999, 2, 2, 1],
    [1, 1, 1, 1, 1, 3, 999, 2, 1, 1],
    [1, 1, 1, 1, 1, 3, 999, 1, 1, 3],
    [1, 1, 1, 1, 2, 3, 999, 1, 2, 3],
    [1, 1, 1, 1, 2, 3, 999, 1, 3, 4],
    [1, 1, 1, 1, 1, 3, 3, 1, 3, 4],
    [1, 1, 1, 1, 1, 3, 3, 1, 3, 4],
    [1, 1, 1, 1, 1, 1, 1, 1, 1, 4],
];

Console.WriteLine(string.Join(" ", Pathfinder.Astar(map, 5, 4, 0, 9)!)); // 5:4 6:4 7:4 7:5 7:6 7:7 6:7 5:7 4:7 4:8 3:8 3:9 2:9 1:9 0:9

public static class Pathfinder
{
    private sealed record Step(double Priority, int Elapsed, string Cell, List<string> Path);

    static string Pack(int row, int column)
    {
        return $"{row}:{column}";
    }

    static int[] Unpack(string cell)
    {
        var parts = cell.Split(':');

        return [int.Parse(parts[0]), int.Parse(parts[1])];
    }

    static bool IsValidNeighbour(int[][] map, HashSet<string> visited, int row, int column)
    {
        if (row < 0 || row >= map.Length)
        {
            return false;
        }

        if (column < 0 || column >= map[row].Length)
        {
            return false;
        }

        return !visited.Contains(Pack(row, column));
    }

    static double MinDistance(int fromRow, int fromColumn, int toRow, int toColumn)
    {
        return double.Hypot(toRow - fromRow, toColumn - fromColumn);
    }

    public static List<string>? Astar(
        int[][] map,
        int fromRow,
        int fromColumn,
        int toRow,
        int toColumn
    )
    {
        HashSet<string> visited = [];
        List<Step> priorityQueue =
        [
            new Step(
                MinDistance(fromRow, fromColumn, toRow, toColumn),
                0,
                Pack(fromRow, fromColumn),
                []
            ),
        ];

        while (priorityQueue.Count > 0)
        {
            var minIndex = 0;

            for (var i = 0; i < priorityQueue.Count; i++)
            {
                if (priorityQueue[i].Priority < priorityQueue[minIndex].Priority)
                {
                    minIndex = i;
                }
            }

            var top = priorityQueue[minIndex];
            priorityQueue.RemoveAt(minIndex);
            var coordinates = Unpack(top.Cell);
            var row = coordinates[0];
            var column = coordinates[1];

            List<string> path = [.. top.Path, top.Cell];

            if (row == toRow && column == toColumn)
            {
                return path;
            }

            visited.Add(top.Cell);

            void TryAddCell(int nextRow, int nextColumn)
            {
                if (!IsValidNeighbour(map, visited, nextRow, nextColumn))
                {
                    return;
                }

                var elapsed = top.Elapsed + map[nextRow][nextColumn];
                var remaining = MinDistance(nextRow, nextColumn, toRow, toColumn);

                priorityQueue.Add(
                    new Step(elapsed + remaining, elapsed, Pack(nextRow, nextColumn), path)
                );
            }

            TryAddCell(row - 1, column);
            TryAddCell(row + 1, column);
            TryAddCell(row, column - 1);
            TryAddCell(row, column + 1);
        }

        return null;
    }
}
