import java.util.*;

class Addition {
    static int reduceRows(int[][] matrix) {
        int bound = 0;
        for (int[] row : matrix) {
            int minimum = Integer.MAX_VALUE;
            for (int value : row) {
                if (value >= 0) {
                    minimum = Math.min(minimum, value);
                }
            }
            bound += minimum;
            for (int i = 0; i < row.length; i++) {
                if (row[i] >= 0) {
                    row[i] -= minimum;
                }
            }
        }
        return bound;
    }

    public static void main(String[] args) {
        int[][] matrix = {{-1, 2, 7}, {3, -1, 4}, {5, 6, -1}};
        int bound = reduceRows(matrix);
        int[][] rows = {{bound}, matrix[0]};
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
        if (!output.equals("10\n-1,0,5")) {
            throw new AssertionError("Unexpected result");
        }
    }
}
