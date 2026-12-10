int[][] map =
[
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 1, 1, 1, 0, 0, 0],
    [0, 0, 0, 0, 1, 0, 0, 0],
    [0, 0, 0, 0, 1, 1, 1, 1],
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 0, 0, 0, 0, 0, 0],
];

Console.WriteLine(string.Join(" ", App.Bfs(map, 5, 3, 2, 6)!));

public static class App
{
    static string Pack(int row, int column)
    {
        return $"{row}:{column}";
    }

    static int[] Unpack(string cell)
    {
        var parts = cell.Split(':');

        return [int.Parse(parts[0]), int.Parse(parts[1])];
    }

    static void TryAddCell(
        int[][] map,
        HashSet<string> visited,
        List<(string Cell, List<string> Path)> nextStep,
        int row,
        int column,
        List<string> path
    )
    {
        if (!IsValidNeighbour(map, visited, row, column))
        {
            return;
        }

        var cell = Pack(row, column);
        List<string> newPath = [.. path, cell];
        nextStep.Add((cell, newPath));
        visited.Add(cell);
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

        if (visited.Contains(Pack(row, column)))
        {
            return false;
        }

        return map[row][column] == 0;
    }

    public static List<string>? Bfs(
        int[][] map,
        int fromRow,
        int fromColumn,
        int toRow,
        int toColumn
    )
    {
        HashSet<string> visited = [];

        var initialCell = Pack(fromRow, fromColumn);
        List<(string Cell, List<string> Path)> step = [(initialCell, [initialCell])];
        visited.Add(initialCell);

        while (step.Count > 0)
        {
            List<(string Cell, List<string> Path)> nextStep = [];

            foreach (var (cell, path) in step)
            {
                var coordinates = Unpack(cell);
                var row = coordinates[0];
                var column = coordinates[1];

                if (row == toRow && column == toColumn)
                {
                    return path;
                }

                TryAddCell(map, visited, nextStep, row - 1, column, path);
                TryAddCell(map, visited, nextStep, row + 1, column, path);
                TryAddCell(map, visited, nextStep, row, column - 1, path);
                TryAddCell(map, visited, nextStep, row, column + 1, path);
            }

            step = nextStep;
        }

        return null; // если путь не найден
    }
}
