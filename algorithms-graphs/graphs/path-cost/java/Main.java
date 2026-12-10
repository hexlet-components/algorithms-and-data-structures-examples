import java.util.*;

public class Main {
    static int pathCost(int[][] matrix, int[] path) {
        int total = 0;
        for (int i = 1; i < path.length; i++) {
            int weight = matrix[path[i - 1]][path[i]];
            if (weight < 0) {
                return -1;
            }
            total += weight;
        }
        return total;
    }

    public static void main(String[] args) {
        int[][] matrix = {{0, 4, -1}, {-1, 0, 3}, {-1, -1, 0}};
        int[][] rows = {
            {pathCost(matrix, new int[] {0, 1, 2})}, {pathCost(matrix, new int[] {2, 1, 0})}
        };
        var lines = new ArrayList<String>();
        for (int[] row : rows) {
            var values = new StringJoiner(",");
            for (int value : row) {
                values.add(Integer.toString(value));
            }
            lines.add(values.toString());
        }
        String output = String.join("\n", lines);
        System.out.println(output);
        if (!output.equals("7\n-1")) {
            throw new AssertionError("Unexpected result");
        }
    }
}
