import java.util.*;

class Addition {
    static boolean visit(int[][] graph, int[] state, int vertex) {
        if (state[vertex] == 1) {
            return true;
        }
        if (state[vertex] == 2) {
            return false;
        }
        state[vertex] = 1;
        for (int next : graph[vertex]) {
            if (visit(graph, state, next)) {
                return true;
            }
        }
        state[vertex] = 2;
        return false;
    }

    static boolean hasCycle(int[][] graph) {
        int[] state = new int[graph.length];
        for (int vertex = 0; vertex < graph.length; vertex++) {
            if (state[vertex] == 0 && visit(graph, state, vertex)) {
                return true;
            }
        }
        return false;
    }

    public static void main(String[] args) {
        int[][] rows = {
            {hasCycle(new int[][] {{1, 2}, {3}, {3}, {}}) ? 1 : 0},
            {hasCycle(new int[][] {{1, 2}, {3}, {3}, {0}}) ? 1 : 0}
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
        if (!output.equals("0\n1")) {
            throw new AssertionError("Unexpected result");
        }
    }
}
