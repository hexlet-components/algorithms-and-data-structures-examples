class Graph:
    def __init__(self, vertices: list[str]) -> None:
        self.vertices = vertices
        self.size = len(vertices)
        self.edges = [[False] * self.size for _ in range(self.size)]

    def add_edge(self, value1: str, value2: str) -> None:
        if value1 not in self.vertices or value2 not in self.vertices:
            raise ValueError("One or both vertices not found")

        row = self.vertices.index(value1)
        column = self.vertices.index(value2)

        self.edges[row][column] = True

    def find_cycle(self) -> list[str] | None:
        white = 0
        gray = 1
        black = 2

        colors = [white] * self.size

        def visit(i: int) -> list[str] | None:
            if colors[i] == gray:
                return [self.vertices[i]]  # старт цикла

            if colors[i] == black:
                return None

            colors[i] = gray

            for j in range(self.size):
                if not self.edges[i][j]:
                    continue

                result = visit(j)

                if result is not None:
                    # замкнуть цикл, если мы вернулись к стартовой вершине
                    if result[0] == self.vertices[i]:
                        return result

                    return result + [self.vertices[i]]

            colors[i] = black

            return None

        for i in range(self.size):
            result = visit(i)

            if result is not None:
                return list(reversed(result))  # чтобы путь шел по порядку

        return None  # цикла нет


graph = Graph(["0", "1", "2", "3", "4", "5", "6"])
graph.add_edge("0", "1")
graph.add_edge("1", "2")
graph.add_edge("1", "5")
graph.add_edge("2", "3")
graph.add_edge("2", "4")
graph.add_edge("5", "6")
graph.add_edge("6", "0")

cycle = graph.find_cycle()  # ['1', '5', '6', '0']
assert cycle is not None
print(",".join(cycle))
