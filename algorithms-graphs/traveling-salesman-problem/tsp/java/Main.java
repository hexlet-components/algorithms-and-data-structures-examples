import java.util.*;

public class Main {
    public static void main(String[] args) {
        var graph = new Graph(List.of("A", "B", "C", "D", "E"));
        graph.addEdge("A", "B", 100);
        graph.addEdge("A", "C", 162);
        graph.addEdge("A", "D", 162);
        graph.addEdge("A", "E", 100);
        graph.addEdge("B", "C", 100);
        graph.addEdge("B", "D", 162);
        graph.addEdge("B", "E", 162);
        graph.addEdge("C", "D", 100);
        graph.addEdge("C", "E", 162);
        graph.addEdge("D", "E", 100);

        var route = graph.tsp();
        System.out.println(String.join(",", route.vertices));
        System.out.println(route.weight);
        // Route {
        //     vertices: ["A", "B", "C", "D", "E", "A"],
        //     weight: 500
        // }
    }
}

class Graph {
    List<String> vertices;
    int size;
    Integer[][] edges;

    Graph(List<String> vertices) {
        this.vertices = vertices;
        this.size = vertices.size();
        this.edges = new Integer[size][size];
    }

    public void addEdge(String value1, String value2, int weight) {
        var row = vertices.indexOf(value1);
        var column = vertices.indexOf(value2);

        edges[row][column] = weight;
        edges[column][row] = weight;
    }

    Route min = null;
    Set<Integer> seen = new HashSet<>();

    public Route tsp() {
        bruteforce(0, new Route(new ArrayList<>(List.of(vertices.get(0))), 0));

        return min;
    }

    private void bruteforce(int i, Route current) {
        seen.add(i);

        if (seen.size() == size) {
            var weight = edges[i][0];

            if (weight != null) {
                var route = current.add(vertices.get(0), weight);

                if (min == null || min.weight > route.weight) {
                    min = route;
                }
            }
        } else {
            for (var j = 0; j < edges[i].length; j++) {
                var weight = edges[i][j];

                if (weight != null && !seen.contains(j)) {
                    bruteforce(j, current.add(vertices.get(j), weight));
                }
            }
        }

        seen.remove(i);
    }
}

class Route {
    List<String> vertices;
    int weight;

    Route(List<String> vertices, int weight) {
        this.vertices = vertices;
        this.weight = weight;
    }

    public Route add(String vertex, int incWeight) {
        var nextVertices = new ArrayList<>(vertices);
        nextVertices.add(vertex);

        return new Route(nextVertices, weight + incWeight);
    }
}
