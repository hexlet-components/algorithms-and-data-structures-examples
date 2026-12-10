def has_cycle(graph: list[list[int]]) -> bool:
    state = [0] * len(graph)

    def visit(vertex: int) -> bool:
        if state[vertex] == 1:
            return True
        if state[vertex] == 2:
            return False
        state[vertex] = 1
        for next_vertex in graph[vertex]:
            if visit(next_vertex):
                return True
        state[vertex] = 2
        return False

    return any(state[vertex] == 0 and visit(vertex) for vertex in range(len(graph)))


rows = [
    [int(has_cycle([[1, 2], [3], [3], []]))],
    [int(has_cycle([[1, 2], [3], [3], [0]]))],
]
output = "\n".join(",".join(map(str, row)) for row in rows)
print(output)
assert output == "0\n1"
