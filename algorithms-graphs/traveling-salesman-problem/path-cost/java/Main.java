import java.util.*;

class Addition {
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
        int[][] matrix = {{0, 10, 15, 20}, {10, 0, 35, 25}, {15, 35, 0, 30}, {20, 25, 30, 0}};
        int[][] rows = {
            {pathCost(matrix, new int[] {0, 1, 2, 3, 0})},
            {pathCost(matrix, new int[] {0, 1, 3, 2, 0})},
            {pathCost(matrix, new int[] {0, 1, 3, 2})}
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
        if (!output.equals("95\n80\n65")) {
            throw new AssertionError("Unexpected result");
        }
    }
}
