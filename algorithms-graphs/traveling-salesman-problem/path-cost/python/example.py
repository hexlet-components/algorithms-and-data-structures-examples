def path_cost(matrix: list[list[int]], path: list[int]) -> int:
    total = 0
    for i in range(1, len(path)):
        weight = matrix[path[i - 1]][path[i]]
        if weight < 0:
            return -1
        total += weight
    return total


matrix = [[0, 10, 15, 20], [10, 0, 35, 25], [15, 35, 0, 30], [20, 25, 30, 0]]
rows = [
    [path_cost(matrix, [0, 1, 2, 3, 0])],
    [path_cost(matrix, [0, 1, 3, 2, 0])],
    [path_cost(matrix, [0, 1, 3, 2])],
]
output = "\n".join(",".join(map(str, row)) for row in rows)
print(output)
assert output == "95\n80\n65"
