import java.util.*;

public class Main {
    public static void main(String[] args) {
        var graph = new Graph(List.of("0", "1", "2", "3", "4", "5", "6"));
        graph.addEdge("0", "1");
        graph.addEdge("1", "2");
        graph.addEdge("1", "5");
        graph.addEdge("2", "3");
        graph.addEdge("2", "4");
        graph.addEdge("5", "6");
        graph.addEdge("6", "0");

        var cycle = graph.findCycle(); // ["1", "5", "6", "0"]
        System.out.println(String.join(",", cycle));
    }
}

class Graph {
    private static final int WHITE = 0;
    private static final int GRAY = 1;
    private static final int BLACK = 2;

    List<String> vertices;
    int size;
    boolean[][] edges;

    Graph(List<String> vertices) {
        this.vertices = vertices;
        this.size = vertices.size();
        this.edges = new boolean[size][size];
    }

    public void addEdge(String value1, String value2) {
        var row = vertices.indexOf(value1);
        var column = vertices.indexOf(value2);

        if (row == -1 || column == -1) {
            throw new IllegalArgumentException("One or both vertices not found");
        }

        edges[row][column] = true;
    }

    public List<String> findCycle() {
        var colors = new int[size];

        for (var i = 0; i < size; i++) {
            var result = visit(i, colors);

            if (result != null) {
                Collections.reverse(result); // чтобы путь шел по порядку

                return result;
            }
        }

        return null; // цикла нет
    }

    private List<String> visit(int i, int[] colors) {
        if (colors[i] == GRAY) {
            return new ArrayList<>(List.of(vertices.get(i))); // старт цикла
        }

        if (colors[i] == BLACK) {
            return null;
        }

        colors[i] = GRAY;

        for (var j = 0; j < size; j++) {
            if (!edges[i][j]) {
                continue;
            }

            var result = visit(j, colors);

            if (result != null) {
                // замкнуть цикл, если мы вернулись к стартовой вершине
                if (result.get(0).equals(vertices.get(i))) {
                    return result;
                }

                result.add(vertices.get(i));

                return result;
            }
        }

        colors[i] = BLACK;

        return null;
    }
}
