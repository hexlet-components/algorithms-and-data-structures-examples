import java.util.*;

public class Main {
    static int[] shortestPath(int[][] graph, int start, int goal) {
        int[] parent = new int[graph.length];
        Arrays.fill(parent, -1);
        var queue = new ArrayList<Integer>();
        queue.add(start);
        parent[start] = start;
        for (int head = 0; head < queue.size(); head++) {
            int vertex = queue.get(head);
            for (int next : graph[vertex]) {
                if (parent[next] != -1) {
                    continue;
                }
                parent[next] = vertex;
                queue.add(next);
            }
        }
        if (parent[goal] == -1) {
            return new int[0];
        }
        var path = new ArrayList<Integer>();
        for (int vertex = goal; ; vertex = parent[vertex]) {
            path.add(vertex);
            if (vertex == start) {
                break;
            }
        }
        Collections.reverse(path);
        return path.stream().mapToInt(Integer::intValue).toArray();
    }

    public static void main(String[] args) {
        int[][] graph = {{1, 2}, {3}, {3}, {}, {}};
        int[][] rows = {
            shortestPath(graph, 0, 3),
            new int[] {shortestPath(graph, 0, 4).length},
            shortestPath(graph, 2, 2)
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
        if (!output.equals("0,1,3\n0\n2")) {
            throw new AssertionError("Unexpected result");
        }
    }
}
