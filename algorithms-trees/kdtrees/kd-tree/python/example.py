class KDTreeNode:
    def __init__(
        self, obj: dict[str, float], dimension: int, parent: KDTreeNode | None
    ) -> None:
        self.obj = obj
        self.dimension = dimension
        self.right: KDTreeNode | None = None
        self.left: KDTreeNode | None = None
        self.parent = parent

    @staticmethod
    def build_tree(
        points: list[dict[str, float]],
        depth: int,
        dimensions: list[str],
        parent: KDTreeNode | None,
    ) -> KDTreeNode | None:
        dim = depth % len(dimensions)
        if len(points) == 0:
            return None
        if len(points) == 1:
            return KDTreeNode(points[0], dim, parent)
        points.sort(key=lambda point: point[dimensions[dim]])
        median = len(points) // 2
        node = KDTreeNode(points[median], dim, parent)
        node.left = KDTreeNode.build_tree(points[:median], depth + 1, dimensions, node)
        node.right = KDTreeNode.build_tree(
            points[median + 1 :], depth + 1, dimensions, node
        )
        return node

    def insert_node(self, value: dict[str, float]) -> None:
        if self._has_point(value, self):
            return
        self._insert_point(value, self)

    def _insert_point(self, value: dict[str, float], node: KDTreeNode) -> None:
        axis = ("x", "y")[node.dimension]
        if value[axis] < node.obj[axis]:
            if node.left is None:
                node.left = KDTreeNode(value, (node.dimension + 1) % 2, node)
            else:
                self._insert_point(value, node.left)
        else:
            if node.right is None:
                node.right = KDTreeNode(value, (node.dimension + 1) % 2, node)
            else:
                self._insert_point(value, node.right)

    def _has_point(self, value: dict[str, float], node: KDTreeNode | None) -> bool:
        if node is None:
            return False
        if value["x"] == node.obj["x"] and value["y"] == node.obj["y"]:
            return True
        axis = ("x", "y")[node.dimension]
        if value[axis] < node.obj[axis]:
            return self._has_point(value, node.left)
        if value[axis] > node.obj[axis]:
            return self._has_point(value, node.right)
        return self._has_point(value, node.left) or self._has_point(value, node.right)

    def remove_node(self, value: dict[str, float]) -> KDTreeNode | None:
        return self._remove_point(value, self)

    def _find_min(self, node: KDTreeNode | None, dimension: int) -> KDTreeNode | None:
        if node is None:
            return None
        if node.dimension == dimension:
            return node if node.left is None else self._find_min(node.left, dimension)
        axis = ("x", "y")[dimension]
        best = node
        for child in [node.left, node.right]:
            candidate = self._find_min(child, dimension)
            if candidate is not None and candidate.obj[axis] < best.obj[axis]:
                best = candidate
        return best

    def _remove_point(
        self, value: dict[str, float], node: KDTreeNode | None
    ) -> KDTreeNode | None:
        if node is None:
            return None
        axis = ("x", "y")[node.dimension]
        if value["x"] == node.obj["x"] and value["y"] == node.obj["y"]:
            if node.right is not None:
                replacement = self._find_min(node.right, node.dimension)
                assert replacement is not None
                node.obj = replacement.obj
                node.right = self._remove_point(replacement.obj, node.right)
            elif node.left is not None:
                replacement = self._find_min(node.left, node.dimension)
                assert replacement is not None
                node.obj = replacement.obj
                node.right = self._remove_point(replacement.obj, node.left)
                node.left = None
            else:
                return None
        else:
            if value[axis] <= node.obj[axis]:
                node.left = self._remove_point(value, node.left)
            if value[axis] >= node.obj[axis]:
                node.right = self._remove_point(value, node.right)
        if node.left is not None:
            node.left.parent = node
        if node.right is not None:
            node.right.parent = node
        return node

    def nearest_search(
        self,
        point: dict[str, float],
        node: KDTreeNode | None,
        best_nodes: list[tuple[dict[str, float], float]],
        max_nodes: int,
    ) -> None:
        if node is None or max_nodes <= 0:
            return
        distance = (
            (point["x"] - node.obj["x"]) ** 2 + (point["y"] - node.obj["y"]) ** 2
        ) ** 0.5
        best_nodes.append((node.obj, distance))
        best_nodes.sort(key=lambda item: item[1])
        if len(best_nodes) > max_nodes:
            best_nodes.pop()
        axis = ("x", "y")[node.dimension]
        delta = point[axis] - node.obj[axis]
        best_child = node.left if delta < 0 else node.right
        other_child = node.right if delta < 0 else node.left
        self.nearest_search(point, best_child, best_nodes, max_nodes)
        if len(best_nodes) < max_nodes or abs(delta) <= best_nodes[-1][1]:
            self.nearest_search(point, other_child, best_nodes, max_nodes)


points: list[dict[str, float]] = [
    {"x": 5, "y": 5},
    {"x": 3, "y": 4},
    {"x": 7, "y": 2},
    {"x": 6, "y": 8},
    {"x": 8, "y": 6},
]
tree = KDTreeNode.build_tree(points, 0, ["x", "y"], None)
assert tree is not None
tree = tree.remove_node({"x": 6, "y": 99})
assert tree is not None
print(tree.obj["x"], tree.obj["y"], tree.dimension)
tree = tree.remove_node({"x": 6, "y": 8})
assert tree is not None
print(tree.obj["x"], tree.obj["y"], tree.dimension)
tree.insert_node({"x": 6, "y": 1})
best: list[tuple[dict[str, float], float]] = []
tree.nearest_search({"x": 6, "y": 0}, tree, best, 1)
print(best[0][0]["x"], best[0][0]["y"])
