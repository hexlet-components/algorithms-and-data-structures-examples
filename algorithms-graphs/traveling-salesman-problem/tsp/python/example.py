class Graph:
    def __init__(self, vertices: list[str]) -> None:
        self.vertices = vertices
        self.size = len(vertices)
        self.edges: list[list[int | None]] = [
            [None] * self.size for _ in range(self.size)
        ]

    def add_edge(self, value1: str, value2: str, weight: int) -> None:
        row = self.vertices.index(value1)
        column = self.vertices.index(value2)

        self.edges[row][column] = weight
        self.edges[column][row] = weight

    def tsp(self) -> Route | None:
        seen = set()
        min_route = None

        def bruteforce(i: int, current: Route) -> None:
            nonlocal min_route

            seen.add(i)

            if len(seen) == self.size:
                weight = self.edges[i][0]

                if weight is not None:
                    route = current.add(self.vertices[0], weight)

                    if min_route is None or min_route.weight > route.weight:
                        min_route = route
            else:
                for j in range(len(self.edges[i])):
                    weight = self.edges[i][j]

                    if weight is not None and j not in seen:
                        bruteforce(j, current.add(self.vertices[j], weight))

            seen.remove(i)

        bruteforce(0, Route([self.vertices[0]], 0))

        return min_route


class Route:
    def __init__(self, vertices: list[str], weight: int) -> None:
        self.vertices = vertices
        self.weight = weight

    def add(self, vertex: str, inc_weight: int) -> Route:
        return Route(self.vertices + [vertex], self.weight + inc_weight)


graph = Graph(["A", "B", "C", "D", "E"])
graph.add_edge("A", "B", 100)
graph.add_edge("A", "C", 162)
graph.add_edge("A", "D", 162)
graph.add_edge("A", "E", 100)
graph.add_edge("B", "C", 100)
graph.add_edge("B", "D", 162)
graph.add_edge("B", "E", 162)
graph.add_edge("C", "D", 100)
graph.add_edge("C", "E", 162)
graph.add_edge("D", "E", 100)

route = graph.tsp()
assert route is not None
print(",".join(route.vertices))
print(route.weight)
# Route(
#     vertices=['A', 'B', 'C', 'D', 'E', 'A'],
#     weight=500
# )
