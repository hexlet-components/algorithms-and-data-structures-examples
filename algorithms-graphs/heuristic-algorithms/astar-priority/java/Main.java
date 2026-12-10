import java.util.*;

class Addition {
    static int priority(int row, int column, int elapsed, int goalRow, int goalColumn) {
        int remaining = Math.abs(row - goalRow) + Math.abs(column - goalColumn);
        return elapsed + remaining;
    }

    public static void main(String[] args) {
        int[][] rows = {{priority(0, 1, 2, 2, 2)}, {priority(1, 2, 3, 2, 2)}};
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
        if (!output.equals("5\n4")) {
            throw new AssertionError("Unexpected result");
        }
    }
}
