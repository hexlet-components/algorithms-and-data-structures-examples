class BinaryTreeNode:
    def __init__(self, value: int, parent: BinaryTreeNode | None = None) -> None:
        self.left: BinaryTreeNode | None = None  # ссылка на левый дочерний узел
        self.right: BinaryTreeNode | None = None  # ссылка на правый дочерний узел
        self.parent = parent  # ссылка на родителя
        self.value = value  # полезная нагрузка


def collect_paths(node: BinaryTreeNode | None, path: list[int]) -> list[list[int]]:
    if node is None:
        return []
    next_path = [*path, node.value]
    if node.left is None and node.right is None:
        return [next_path]
    return collect_paths(node.left, next_path) + collect_paths(node.right, next_path)


root = BinaryTreeNode(8)
root.left = BinaryTreeNode(3, root)
root.right = BinaryTreeNode(10, root)
root.left.left = BinaryTreeNode(1, root.left)
root.left.right = BinaryTreeNode(6, root.left)

paths = collect_paths(root, [])
for path in paths:
    print(*path)
