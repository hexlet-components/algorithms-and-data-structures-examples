def reduce_rows(matrix: list[list[int]]) -> int:
    bound = 0
    for row in matrix:
        minimum = min(value for value in row if value >= 0)
        bound += minimum
        for i in range(len(row)):
            if row[i] >= 0:
                row[i] -= minimum
    return bound


matrix = [[-1, 2, 7], [3, -1, 4], [5, 6, -1]]
bound = reduce_rows(matrix)
rows = [[bound], matrix[0]]
output = "\n".join(",".join(map(str, row)) for row in rows)
print(output)
assert output == "10\n-1,0,5"
