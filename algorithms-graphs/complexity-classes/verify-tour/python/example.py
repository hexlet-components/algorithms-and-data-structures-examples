def verify_tour(matrix: list[list[int]], tour: list[int], limit: int) -> bool:
    n = len(matrix)
    if len(tour) != n + 1 or tour[0] != tour[n]:
        return False
    seen: set[int] = set()
    total = 0
    for i in range(n):
        start, end = tour[i], tour[i + 1]
        if not (0 <= start < n and 0 <= end < n) or start in seen:
            return False
        seen.add(start)
        if matrix[start][end] < 0:
            return False
        total += matrix[start][end]
    return total <= limit


matrix = [[0, 10, 15, 20], [10, 0, 35, 25], [15, 35, 0, 30], [20, 25, 30, 0]]
rows = [
    [int(verify_tour(matrix, [0, 1, 3, 2, 0], 80))],
    [int(verify_tour(matrix, [0, 1, 3, 2, 0], 79))],
    [int(verify_tour(matrix, [0, 1, 0, 2, 0], 80))],
]
output = "\n".join(",".join(map(str, row)) for row in rows)
print(output)
assert output == "1\n0\n0"
