class Vertex:
    def __init__(self, value: str) -> None:
        self.value = value
        self.adjacent_vertices: list[Vertex] = []

    def add_link(self, vertex: Vertex) -> None:
        if not self.is_linked(vertex):
            self.adjacent_vertices.append(vertex)
            vertex.adjacent_vertices.append(self)

    def is_linked(self, vertex: Vertex) -> bool:
        return vertex in self.adjacent_vertices


class Graph:
    def __init__(self) -> None:
        self.vertices: list[Vertex] = []

    def get_vertex(self, value: str) -> Vertex | None:
        return next((vertex for vertex in self.vertices if vertex.value == value), None)

    def add_vertex(self, value: str) -> None:
        if self.get_vertex(value) is None:
            self.vertices.append(Vertex(value))

    def add_edge(self, value1: str, value2: str) -> None:
        vertex1 = self.get_vertex(value1)
        vertex2 = self.get_vertex(value2)

        if vertex1 is not None and vertex2 is not None:
            vertex1.add_link(vertex2)

    def iterative_dfs(self, start_value: str, end_value: str) -> list[str]:
        start = self.get_vertex(start_value)
        assert start is not None
        routes = []
        vertices = [(start, [])]

        while vertices:
            current, previous = vertices.pop()
            visited = previous + [current.value]

            if current.value == end_value:
                routes.append("-".join(visited))
            else:
                for neighbour in current.adjacent_vertices:
                    if neighbour.value not in visited:
                        vertices.append((neighbour, visited))

        return routes


graph = Graph()

graph.add_vertex("Москва")
graph.add_vertex("Санкт Петербург")
graph.add_vertex("Калининград")
graph.add_vertex("Омск")
graph.add_vertex("Новосибирск")
graph.add_vertex("Якутск")

graph.add_edge("Санкт Петербург", "Калининград")
graph.add_edge("Калининград", "Москва")
graph.add_edge("Калининград", "Якутск")
graph.add_edge("Москва", "Якутск")
graph.add_edge("Москва", "Омск")
graph.add_edge("Москва", "Новосибирск")
graph.add_edge("Омск", "Новосибирск")

print(", ".join(graph.iterative_dfs("Новосибирск", "Калининград")))
