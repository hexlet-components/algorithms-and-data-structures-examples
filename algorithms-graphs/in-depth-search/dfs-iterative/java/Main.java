import java.util.*;

public class Main {
    public static void main(String[] args) {
        var graph = new Graph();

        graph.addVertex("Москва");
        graph.addVertex("Санкт Петербург");
        graph.addVertex("Калининград");
        graph.addVertex("Омск");
        graph.addVertex("Новосибирск");
        graph.addVertex("Якутск");

        graph.addEdge("Санкт Петербург", "Калининград");
        graph.addEdge("Калининград", "Москва");
        graph.addEdge("Калининград", "Якутск");
        graph.addEdge("Москва", "Якутск");
        graph.addEdge("Москва", "Омск");
        graph.addEdge("Москва", "Новосибирск");
        graph.addEdge("Омск", "Новосибирск");

        System.out.println(String.join(", ", graph.iterativeDfs("Новосибирск", "Калининград")));
    }
}

class Vertex {
    String value;
    List<Vertex> adjacentVertices = new ArrayList<>();

    Vertex(String value) {
        this.value = value;
    }

    public void addLink(Vertex vertex) {
        if (!isLinked(vertex)) {
            adjacentVertices.add(vertex);
            vertex.adjacentVertices.add(this);
        }
    }

    public boolean isLinked(Vertex vertex) {
        return adjacentVertices.contains(vertex);
    }
}

class Graph {
    List<Vertex> vertices = new ArrayList<>();

    public Vertex getVertex(String value) {
        return vertices.stream()
                .filter(vertex -> vertex.value.equals(value))
                .findFirst()
                .orElse(null);
    }

    public void addVertex(String value) {
        if (getVertex(value) == null) {
            vertices.add(new Vertex(value));
        }
    }

    public void addEdge(String value1, String value2) {
        var vertex1 = getVertex(value1);
        var vertex2 = getVertex(value2);

        if (vertex1 != null && vertex2 != null) {
            vertex1.addLink(vertex2);
        }
    }

    public List<String> iterativeDfs(String startValue, String endValue) {
        var start = getVertex(startValue);
        List<String> routes = new ArrayList<>();
        Deque<Map.Entry<Vertex, List<String>>> vertices = new ArrayDeque<>();
        vertices.push(Map.entry(start, List.of()));

        while (!vertices.isEmpty()) {
            var top = vertices.pop();
            var current = top.getKey();
            List<String> visited = new ArrayList<>(top.getValue());
            visited.add(current.value);

            if (current.value.equals(endValue)) {
                routes.add(String.join("-", visited));
            } else {
                for (var neighbour : current.adjacentVertices) {
                    if (!visited.contains(neighbour.value)) {
                        vertices.push(Map.entry(neighbour, visited));
                    }
                }
            }
        }

        return routes;
    }
}
