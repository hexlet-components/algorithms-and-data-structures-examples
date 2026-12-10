import java.util.*;

public class Main {
    static int[] dfsOrder(int[][] graph, int start) {
        var stack = new ArrayDeque<Integer>();
        var order = new ArrayList<Integer>();
        boolean[] seen = new boolean[graph.length];
        stack.push(start);
        while (!stack.isEmpty()) {
            int vertex = stack.pop();
            if (seen[vertex]) {
                continue;
            }
            seen[vertex] = true;
            order.add(vertex);
            for (int i = graph[vertex].length - 1; i >= 0; i--) {
                stack.push(graph[vertex][i]);
            }
        }
        return order.stream().mapToInt(Integer::intValue).toArray();
    }

    public static void main(String[] args) {
        int[][] graph = {{1, 2}, {2}, {0}, {}};
        int[][] rows = {dfsOrder(graph, 0), dfsOrder(graph, 3)};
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
        if (!output.equals("0,1,2\n3")) {
            throw new AssertionError("Unexpected result");
        }
    }
}
