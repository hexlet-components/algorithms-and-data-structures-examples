def shortest_path(graph: list[list[int]], start: int, goal: int) -> list[int]:
    parent = [-1] * len(graph)
    queue = [start]
    parent[start] = start
    head = 0
    while head < len(queue):
        vertex = queue[head]
        head += 1
        for next_vertex in graph[vertex]:
            if parent[next_vertex] != -1:
                continue
            parent[next_vertex] = vertex
            queue.append(next_vertex)
    if parent[goal] == -1:
        return []
    path = [goal]
    while path[-1] != start:
        path.append(parent[path[-1]])
    return path[::-1]


graph = [[1, 2], [3], [3], [], []]
rows = [
    shortest_path(graph, 0, 3),
    [len(shortest_path(graph, 0, 4))],
    shortest_path(graph, 2, 2),
]
output = "\n".join(",".join(map(str, row)) for row in rows)
print(output)
assert output == "0,1,3\n0\n2"
