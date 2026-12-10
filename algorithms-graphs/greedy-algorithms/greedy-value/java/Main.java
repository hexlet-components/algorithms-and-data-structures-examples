import java.util.*;

class Addition {
    static int greedyValue(int[] weights, int[] values, int capacity) {
        int total = 0;
        for (int i = 0; i < weights.length; i++) {
            if (weights[i] <= capacity) {
                capacity -= weights[i];
                total += values[i];
            }
        }
        return total;
    }

    public static void main(String[] args) {
        int[][] rows = {
            {greedyValue(new int[] {10, 20, 30}, new int[] {60, 100, 120}, 50)}, {100 + 120}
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
        if (!output.equals("160\n220")) {
            throw new AssertionError("Unexpected result");
        }
    }
}
