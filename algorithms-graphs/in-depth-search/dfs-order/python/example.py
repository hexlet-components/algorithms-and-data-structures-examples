def dfs_order(graph: list[list[int]], start: int) -> list[int]:
    stack = [start]
    seen: set[int] = set()
    order: list[int] = []
    while stack:
        vertex = stack.pop()
        if vertex in seen:
            continue
        seen.add(vertex)
        order.append(vertex)
        stack.extend(reversed(graph[vertex]))
    return order


graph = [[1, 2], [2], [0], []]
rows = [dfs_order(graph, 0), dfs_order(graph, 3)]
output = "\n".join(",".join(map(str, row)) for row in rows)
print(output)
assert output == "0,1,2\n3"
