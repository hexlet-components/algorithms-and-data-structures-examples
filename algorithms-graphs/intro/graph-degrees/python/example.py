graph = [[1, 2], [3], [3], []]
edges = sum(len(neighbours) for neighbours in graph)
rows = [[len(graph), edges], [len(neighbours) for neighbours in graph]]
output = "\n".join(",".join(map(str, row)) for row in rows)
print(output)
assert output == "4,4\n2,1,1,0"
