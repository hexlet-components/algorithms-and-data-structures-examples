import java.util.*;

class Addition {
    static boolean verifyTour(int[][] matrix, int[] tour, int limit) {
        int n = matrix.length;
        if (tour.length != n + 1 || tour[0] != tour[n]) {
            return false;
        }
        boolean[] seen = new boolean[n];
        int total = 0;
        for (int i = 0; i < n; i++) {
            int from = tour[i], to = tour[i + 1];
            if (from < 0 || from >= n || to < 0 || to >= n || seen[from]) {
                return false;
            }
            seen[from] = true;
            if (matrix[from][to] < 0) {
                return false;
            }
            total += matrix[from][to];
        }
        return total <= limit;
    }

    public static void main(String[] args) {
        int[][] matrix = {{0, 10, 15, 20}, {10, 0, 35, 25}, {15, 35, 0, 30}, {20, 25, 30, 0}};
        int[][] rows = {
            {verifyTour(matrix, new int[] {0, 1, 3, 2, 0}, 80) ? 1 : 0},
            {verifyTour(matrix, new int[] {0, 1, 3, 2, 0}, 79) ? 1 : 0},
            {verifyTour(matrix, new int[] {0, 1, 0, 2, 0}, 80) ? 1 : 0}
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
        if (!output.equals("1\n0\n0")) {
            throw new AssertionError("Unexpected result");
        }
    }
}
