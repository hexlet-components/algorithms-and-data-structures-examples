import java.util.ArrayList;
import java.util.HashSet;
import java.util.List;
import java.util.Set;
import java.util.function.BiConsumer;

public class Main {
    public static void main(String[] args) {
        int[][] map = {
            {1, 1, 2, 2, 2, 2, 2, 2, 2, 1},
            {1, 1, 2, 2, 2, 2, 2, 2, 2, 1},
            {1, 1, 1, 999, 999, 999, 999, 2, 2, 1},
            {1, 1, 1, 1, 1, 3, 999, 2, 1, 1},
            {1, 1, 1, 1, 1, 3, 999, 1, 1, 3},
            {1, 1, 1, 1, 2, 3, 999, 1, 2, 3},
            {1, 1, 1, 1, 2, 3, 999, 1, 3, 4},
            {1, 1, 1, 1, 1, 3, 3, 1, 3, 4},
            {1, 1, 1, 1, 1, 3, 3, 1, 3, 4},
            {1, 1, 1, 1, 1, 1, 1, 1, 1, 4},
        };

        System.out.println(
                String.join(
                        " ",
                        Astar.astar(
                                map, 5, 4, 0,
                                9))); // 5:4 6:4 7:4 7:5 7:6 7:7 6:7 5:7 4:7 4:8 3:8 3:9 2:9 1:9 0:9
    }
}

class Step {
    double priority;
    int elapsed;
    String cell;
    List<String> path;

    Step(double priority, int elapsed, String cell, List<String> path) {
        this.priority = priority;
        this.elapsed = elapsed;
        this.cell = cell;
        this.path = path;
    }
}

class Astar {
    public static String pack(int row, int column) {
        return row + ":" + column;
    }

    public static int[] unpack(String cell) {
        var parts = cell.split(":");

        return new int[] {Integer.parseInt(parts[0]), Integer.parseInt(parts[1])};
    }

    public static boolean isValidNeighbour(int[][] map, Set<String> visited, int row, int column) {
        if (row < 0 || row >= map.length) {
            return false;
        }

        if (column < 0 || column >= map[row].length) {
            return false;
        }

        return !visited.contains(pack(row, column));
    }

    public static double minDistance(int fromRow, int fromColumn, int toRow, int toColumn) {
        return Math.hypot(toRow - fromRow, toColumn - fromColumn);
    }

    public static List<String> astar(
            int[][] map, int fromRow, int fromColumn, int toRow, int toColumn) {
        Set<String> visited = new HashSet<>();
        List<Step> priorityQueue = new ArrayList<>();
        priorityQueue.add(
                new Step(
                        minDistance(fromRow, fromColumn, toRow, toColumn),
                        0,
                        pack(fromRow, fromColumn),
                        List.of()));

        while (!priorityQueue.isEmpty()) {
            var minIndex = 0;

            for (var i = 0; i < priorityQueue.size(); i++) {
                if (priorityQueue.get(i).priority < priorityQueue.get(minIndex).priority) {
                    minIndex = i;
                }
            }

            var top = priorityQueue.remove(minIndex);
            var coordinates = unpack(top.cell);
            var row = coordinates[0];
            var column = coordinates[1];

            List<String> path = new ArrayList<>(top.path);
            path.add(top.cell);

            if (row == toRow && column == toColumn) {
                return path;
            }

            visited.add(top.cell);

            BiConsumer<Integer, Integer> tryAddCell =
                    (nextRow, nextColumn) -> {
                        if (!isValidNeighbour(map, visited, nextRow, nextColumn)) {
                            return;
                        }

                        var elapsed = top.elapsed + map[nextRow][nextColumn];
                        var remaining = minDistance(nextRow, nextColumn, toRow, toColumn);

                        priorityQueue.add(
                                new Step(
                                        elapsed + remaining,
                                        elapsed,
                                        pack(nextRow, nextColumn),
                                        path));
                    };

            tryAddCell.accept(row - 1, column);
            tryAddCell.accept(row + 1, column);
            tryAddCell.accept(row, column - 1);
            tryAddCell.accept(row, column + 1);
        }

        return null;
    }
}
