def path_cost(matrix: list[list[int]], path: list[int]) -> int:
    total = 0
    for i in range(1, len(path)):
        weight = matrix[path[i - 1]][path[i]]
        if weight < 0:
            return -1
        total += weight
    return total


matrix = [[0, 4, -1], [-1, 0, 3], [-1, -1, 0]]
rows = [[path_cost(matrix, [0, 1, 2])], [path_cost(matrix, [2, 1, 0])]]
output = "\n".join(",".join(map(str, row)) for row in rows)
print(output)
assert output == "7\n-1"
