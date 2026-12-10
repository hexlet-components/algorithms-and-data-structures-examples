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


points: list[dict[str, float]] = [
    {"x": 1, "y": 2},
    {"x": 3, "y": 4},
    {"x": 5, "y": 6},
    {"x": 7, "y": 8},
]

tree = KDTreeNode.build_tree(points, 0, ["x", "y"], None)
assert tree is not None
assert tree.left is not None
assert tree.right is not None
assert tree.left.left is not None
print(tree.obj["x"], tree.obj["y"])
print(tree.left.obj["x"], tree.left.obj["y"])
print(tree.right.obj["x"], tree.right.obj["y"])
print(tree.left.left.obj["x"], tree.left.left.obj["y"])
