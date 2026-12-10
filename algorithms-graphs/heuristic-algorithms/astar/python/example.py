import math
from typing import Any


def astar(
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

        return pack(row, column) not in visited

    def min_distance(
        from_row: int, from_column: int, to_row: int, to_column: int
    ) -> float:
        return math.hypot(to_row - from_row, to_column - from_column)

    priority_queue: list[dict[str, Any]] = [
        {
            "priority": min_distance(from_row, from_column, to_row, to_column),
            "elapsed": 0,
            "cell": pack(from_row, from_column),
            "path": [],
        }
    ]

    while priority_queue:
        top = min(priority_queue, key=lambda item: item["priority"])
        priority_queue.remove(top)

        row, column = unpack(top["cell"])
        path = top["path"] + [top["cell"]]

        if row == to_row and column == to_column:
            return path

        visited.add(top["cell"])

        def try_add_cell(row: int, column: int) -> None:
            if not is_valid_neighbour(row, column):
                return

            elapsed = top["elapsed"] + map[row][column]
            remaining = min_distance(row, column, to_row, to_column)

            priority_queue.append(
                {
                    "priority": elapsed + remaining,
                    "elapsed": elapsed,
                    "cell": pack(row, column),
                    "path": path,
                }
            )

        try_add_cell(row - 1, column)
        try_add_cell(row + 1, column)
        try_add_cell(row, column - 1)
        try_add_cell(row, column + 1)

    return None


map = [
    [1, 1, 2, 2, 2, 2, 2, 2, 2, 1],
    [1, 1, 2, 2, 2, 2, 2, 2, 2, 1],
    [1, 1, 1, 999, 999, 999, 999, 2, 2, 1],
    [1, 1, 1, 1, 1, 3, 999, 2, 1, 1],
    [1, 1, 1, 1, 1, 3, 999, 1, 1, 3],
    [1, 1, 1, 1, 2, 3, 999, 1, 2, 3],
    [1, 1, 1, 1, 2, 3, 999, 1, 3, 4],
    [1, 1, 1, 1, 1, 3, 3, 1, 3, 4],
    [1, 1, 1, 1, 1, 3, 3, 1, 3, 4],
    [1, 1, 1, 1, 1, 1, 1, 1, 1, 4],
]

path = astar(map, 5, 4, 0, 9)
assert path is not None
print(" ".join(path))  # 5:4 6:4 7:4 7:5 7:6 7:7 6:7 5:7 4:7 4:8 3:8 3:9 2:9 1:9 0:9
