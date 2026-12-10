def priority(
    row: int, column: int, elapsed: int, goal_row: int, goal_column: int
) -> int:
    remaining = abs(row - goal_row) + abs(column - goal_column)
    return elapsed + remaining


rows = [[priority(0, 1, 2, 2, 2)], [priority(1, 2, 3, 2, 2)]]
output = "\n".join(",".join(map(str, row)) for row in rows)
print(output)
assert output == "5\n4"
