def bfs(
    map: list[list[int]], from_row: int, from_column: int, to_row: int, to_column: int
) -> list[str] | None:
    def pack(row: int, column: int) -> str:
        return f"{row}:{column}"

    def unpack(cell: str) -> list[int]:
        return [int(part) for part in cell.split(":")]

    visited = set()

    def is_valid_neighbour(row: int, column: int) -> bool:
        if row < 0 or row >= len(map):
            return False

        if column < 0 or column >= len(map[row]):
            return False

        if pack(row, column) in visited:
            return False

        return map[row][column] == 0

    initial_cell = pack(from_row, from_column)
    step = {initial_cell: [initial_cell]}
    visited.add(initial_cell)

    while step:
        next_step = {}

        def try_add_cell(row: int, column: int, path: list[str]) -> None:
            if is_valid_neighbour(row, column):
                cell = pack(row, column)
                next_step[cell] = path + [cell]
                visited.add(cell)

        for cell, path in step.items():
            row, column = unpack(cell)

            if row == to_row and column == to_column:
                return path

            try_add_cell(row - 1, column, path)
            try_add_cell(row + 1, column, path)
            try_add_cell(row, column - 1, path)
            try_add_cell(row, column + 1, path)

        step = next_step

    return None  # если путь не найден


map = [
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 1, 1, 1, 0, 0, 0],
    [0, 0, 0, 0, 1, 0, 0, 0],
    [0, 0, 0, 0, 1, 1, 1, 1],
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 0, 0, 0, 0, 0, 0],
    [0, 0, 0, 0, 0, 0, 0, 0],
]

path = bfs(map, 5, 3, 2, 6)
assert path is not None
print(" ".join(path))
