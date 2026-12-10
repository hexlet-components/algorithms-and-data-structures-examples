import math
from typing import Any


class Node:
    def __init__(
        self, matrix: list[list[float]], bound: float, route: list[list[int]]
    ) -> None:
        self.matrix = matrix
        self.bound = bound
        self.route = route

    @staticmethod
    def clone_matrix(matrix: list[list[float]]) -> list[list[float]]:
        return [row[:] for row in matrix]

    @staticmethod
    def sum_finites(values: list[float]) -> float:
        return sum(value for value in values if math.isfinite(value))

    @staticmethod
    def row_mins(matrix: list[list[float]]) -> list[float]:
        return [min(row) for row in matrix]

    @staticmethod
    def column_mins(matrix: list[list[float]]) -> list[float]:
        return [min(row[column] for row in matrix) for column in range(len(matrix))]

    @staticmethod
    def reduce_rows(matrix: list[list[float]], mins: list[float]) -> None:
        for row in range(len(matrix)):
            if not math.isfinite(mins[row]):
                continue

            for column in range(len(matrix)):
                matrix[row][column] -= mins[row]

    @staticmethod
    def reduce_columns(matrix: list[list[float]], mins: list[float]) -> None:
        for row in range(len(matrix)):
            for column in range(len(matrix)):
                if math.isfinite(mins[column]):
                    matrix[row][column] -= mins[column]

    @staticmethod
    def reduce(matrix: list[list[float]]) -> float:
        row_mins = Node.row_mins(matrix)
        Node.reduce_rows(matrix, row_mins)

        column_mins = Node.column_mins(matrix)
        Node.reduce_columns(matrix, column_mins)

        return Node.sum_finites(row_mins) + Node.sum_finites(column_mins)

    def get_cell_with_max_penalty(self) -> list[Any] | None:
        max_penalty = -math.inf
        cell_with_max_penalty = None
        size = len(self.matrix)

        for row in range(size):
            for column in range(size):
                if self.matrix[row][column] != 0:
                    continue

                row_min = math.inf

                for i in range(size):
                    if not math.isfinite(self.matrix[row][i]) or i == column:
                        continue

                    row_min = min(row_min, self.matrix[row][i])

                column_min = math.inf

                for i in range(size):
                    if not math.isfinite(self.matrix[i][column]) or i == row:
                        continue

                    column_min = min(column_min, self.matrix[i][column])

                penalty = row_min + column_min

                if max_penalty < penalty:
                    max_penalty = penalty
                    cell_with_max_penalty = [row, column, max_penalty]

        return cell_with_max_penalty


def find_next_start_city(edges: list[list[int]], start_city: int) -> int:
    for i, edge in enumerate(edges):
        if edge[1] == start_city:
            return i

    return -1


def find_next_end_city(edges: list[list[int]], end_city: int) -> int:
    for i, edge in enumerate(edges):
        if edge[0] == end_city:
            return i

    return -1


def get_close_edges(route: list[list[int]]) -> list[list[int]]:
    result = []
    edges = list(route)

    while edges:
        length = 1
        start_city = edges[0][0]
        end_city = edges[0][1]
        edges.pop(0)

        index = find_next_start_city(edges, start_city)

        while index != -1:
            length += 1
            start_city = edges[index][0]
            edges.pop(index)
            index = find_next_start_city(edges, start_city)

        index = find_next_end_city(edges, end_city)

        while index != -1:
            length += 1
            end_city = edges[index][1]
            edges.pop(index)
            index = find_next_end_city(edges, end_city)

        if length >= 2:
            result.append([end_city, start_city])

    return result


def make_children(min_node: Node) -> list[Node]:
    cell = min_node.get_cell_with_max_penalty()
    assert cell is not None
    row, column, left_penalty = cell

    left_matrix = Node.clone_matrix(min_node.matrix)
    left_matrix[row][column] = math.inf
    Node.reduce(left_matrix)
    left_child = Node(left_matrix, min_node.bound + left_penalty, list(min_node.route))

    right_matrix = Node.clone_matrix(min_node.matrix)
    right_matrix[column][row] = math.inf

    for i in range(len(right_matrix)):
        right_matrix[row][i] = math.inf
        right_matrix[i][column] = math.inf

    right_route = min_node.route + [[row, column]]

    for curr_row, curr_column in get_close_edges(right_route):
        right_matrix[curr_row][curr_column] = math.inf

    right_penalty = Node.reduce(right_matrix)
    right_child = Node(right_matrix, min_node.bound + right_penalty, right_route)

    return [left_child, right_child]


def little(matrix: list[list[float]]) -> dict[str, Any] | None:
    root_matrix = Node.clone_matrix(matrix)
    min_bound = Node.reduce(root_matrix)
    priority_queue = [Node(root_matrix, min_bound, [])]
    record: dict[str, Any] | None = None

    while priority_queue:
        min_node = min(priority_queue, key=lambda node: node.bound)
        priority_queue.remove(min_node)

        if record is not None and record["length"] <= min_node.bound:
            break

        if len(min_node.route) == len(matrix) - 2:
            for row in range(len(matrix)):
                for column in range(len(matrix)):
                    if math.isfinite(min_node.matrix[row][column]):
                        min_node.bound += min_node.matrix[row][column]
                        min_node.route.append([row, column])

            if record is None or record["length"] > min_node.bound:
                record = {"length": min_node.bound, "route": min_node.route}
        else:
            left_child, right_child = make_children(min_node)

            priority_queue.append(left_child)
            priority_queue.append(right_child)

    return record


matrix = [
    [math.inf, 27, 43, 16, 30, 26],
    [7, math.inf, 16, 1, 30, 25],
    [20, 13, math.inf, 35, 5, 0],
    [21, 16, 25, math.inf, 18, 18],
    [12, 46, 27, 48, math.inf, 5],
    [23, 5, 5, 9, 5, math.inf],
]

record = little(matrix)
assert record is not None
print(record["length"])  # 63
print(
    " ".join(f"{start}-{end}" for start, end in record["route"])
)  # 0-3 1-0 4-5 2-4 3-2 5-1
