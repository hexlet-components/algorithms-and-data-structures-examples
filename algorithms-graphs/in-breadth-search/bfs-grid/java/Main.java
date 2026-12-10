import java.util.*;

public class Main {
    public static void main(String[] args) {
        int[][] map = {
            {0, 0, 0, 0, 0, 0, 0, 0},
            {0, 0, 0, 0, 0, 0, 0, 0},
            {0, 0, 1, 1, 1, 0, 0, 0},
            {0, 0, 0, 0, 1, 0, 0, 0},
            {0, 0, 0, 0, 1, 1, 1, 1},
            {0, 0, 0, 0, 0, 0, 0, 0},
            {0, 0, 0, 0, 0, 0, 0, 0},
            {0, 0, 0, 0, 0, 0, 0, 0},
        };

        System.out.println(String.join(" ", App.bfs(map, 5, 3, 2, 6)));
    }
}

class App {
    static String pack(int row, int column) {
        return row + ":" + column;
    }

    static int[] unpack(String cell) {
        var parts = cell.split(":");

        return new int[] {Integer.parseInt(parts[0]), Integer.parseInt(parts[1])};
    }

    static void tryAddCell(
            int[][] map,
            Set<String> visited,
            Map<String, List<String>> nextStep,
            int row,
            int column,
            List<String> path) {
        if (!isValidNeighbour(map, visited, row, column)) {
            return;
        }

        var cell = pack(row, column);
        var newPath = new ArrayList<>(path);
        newPath.add(cell);
        nextStep.put(cell, newPath);
        visited.add(cell);
    }

    static boolean isValidNeighbour(int[][] map, Set<String> visited, int row, int column) {
        if (row < 0 || row >= map.length) {
            return false;
        }

        if (column < 0 || column >= map[row].length) {
            return false;
        }

        if (visited.contains(pack(row, column))) {
            return false;
        }

        return map[row][column] == 0;
    }

    public static List<String> bfs(
            int[][] map, int fromRow, int fromColumn, int toRow, int toColumn) {
        Set<String> visited = new HashSet<>();

        var initialCell = pack(fromRow, fromColumn);
        Map<String, List<String>> step = new LinkedHashMap<>();
        step.put(initialCell, List.of(initialCell));
        visited.add(initialCell);

        while (!step.isEmpty()) {
            Map<String, List<String>> nextStep = new LinkedHashMap<>();

            for (var entry : step.entrySet()) {
                var coordinates = unpack(entry.getKey());
                var row = coordinates[0];
                var column = coordinates[1];
                var path = entry.getValue();

                if (row == toRow && column == toColumn) {
                    return path;
                }

                tryAddCell(map, visited, nextStep, row - 1, column, path);
                tryAddCell(map, visited, nextStep, row + 1, column, path);
                tryAddCell(map, visited, nextStep, row, column - 1, path);
                tryAddCell(map, visited, nextStep, row, column + 1, path);
            }

            step = nextStep;
        }

        return null; // если путь не найден
    }
}
