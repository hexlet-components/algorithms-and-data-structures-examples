class AvlTreeNode:
    def __init__(self, value: int, parent: AvlTreeNode | None = None) -> None:
        self.left: AvlTreeNode | None = None  # ссылка на левый дочерний узел
        self.right: AvlTreeNode | None = None  # ссылка на правый дочерний узел
        self.balance_factor = 0  # показатель сбалансированности
        self.height = 1  # высота поддерева с единственным узлом
        self.parent = parent  # ссылка на родителя
        self.value = value  # полезная нагрузка


def height(node: AvlTreeNode | None) -> int:
    return 0 if node is None else node.height


def update_node(node: AvlTreeNode) -> None:
    node.height = 1 + max(height(node.left), height(node.right))
    node.balance_factor = height(node.left) - height(node.right)


def rotate_right(node: AvlTreeNode) -> AvlTreeNode:
    pivot = node.left
    assert pivot is not None
    parent = node.parent
    node.left = pivot.right
    if node.left is not None:
        node.left.parent = node
    pivot.right = node
    pivot.parent = parent
    node.parent = pivot

    if parent is not None:
        if parent.left is node:
            parent.left = pivot
        else:
            parent.right = pivot

    update_node(node)
    update_node(pivot)
    return pivot


root = AvlTreeNode(40)
root.left = AvlTreeNode(20, root)
root.right = AvlTreeNode(50, root)
root.left.left = AvlTreeNode(10, root.left)
root.left.right = AvlTreeNode(30, root.left)
root.left.left.left = AvlTreeNode(5, root.left.left)

update_node(root.left.left)
update_node(root.left)
update_node(root)
print(root.value, root.balance_factor)

root = rotate_right(root)
print(root.value, root.balance_factor)
assert root.right is not None
assert root.right.left is not None
assert root.right.left.parent is not None
print(root.right.left.value, root.right.left.parent.value)
