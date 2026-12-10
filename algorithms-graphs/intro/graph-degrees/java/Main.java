import java.util.*;

public class Main {

    public static void main(String[] args) {
        int[][] graph = {{1, 2}, {3}, {3}, {}};
        int edges = 0;
        int[] degrees = new int[graph.length];
        for (int i = 0; i < graph.length; i++) {
            degrees[i] = graph[i].length;
            edges += degrees[i];
        }
        int[][] rows = {{graph.length, edges}, degrees};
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
        if (!output.equals("4,4\n2,1,1,0")) {
            throw new AssertionError("Unexpected result");
        }
    }
}
