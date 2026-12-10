class BinaryTreeNode:
    def __init__(self, value: int, parent: BinaryTreeNode | None = None) -> None:
        self.left: BinaryTreeNode | None = None  # ссылка на левый дочерний узел
        self.right: BinaryTreeNode | None = None  # ссылка на правый дочерний узел
        self.parent = parent  # ссылка на родителя
        self.value = value  # полезная нагрузка

    def find_node(self, value: int) -> BinaryTreeNode | None:
        node = self
        while node:
            if value == node.value:
                return node
            if value < node.value:
                node = node.left
            else:
                node = node.right
        return None

    def insert_node(self, value: int) -> None:
        return self._insert_node(value, self)

    def _insert_node(self, value: int, parent_node: BinaryTreeNode) -> None:
        if value < parent_node.value:
            if parent_node.left is None:
                parent_node.left = BinaryTreeNode(value, parent_node)
            else:
                self._insert_node(value, parent_node.left)
        elif value > parent_node.value:
            if parent_node.right is None:
                parent_node.right = BinaryTreeNode(value, parent_node)
            else:
                self._insert_node(value, parent_node.right)

    def remove_node(self, value: int) -> BinaryTreeNode | None:
        return self._remove_node(value, self)

    def _remove_node(
        self, value: int, node: BinaryTreeNode | None
    ) -> BinaryTreeNode | None:
        if node is None:
            return None

        if value < node.value:
            node.left = self._remove_node(value, node.left)
            return node
        elif value > node.value:
            node.right = self._remove_node(value, node.right)
            return node
        else:
            if node.left is None:
                return node.right
            elif node.right is None:
                return node.left
            else:
                original = node
                node = node.right
                while node.left:
                    node = node.left
                node.right = self._remove_node(node.value, original.right)
                node.left = original.left
                return node


def print_find(root: BinaryTreeNode, value: int) -> None:
    node = root.find_node(value)
    print(f"find {value} {'null' if node is None else node.value}")


root = BinaryTreeNode(8)
for value in [3, 10, 1, 6, 14, 4, 7, 13]:
    root.insert_node(value)

print_find(root, 6)
print_find(root, 5)
print_find(root, 13)

print("remove 3")
root.remove_node(3)
print_find(root, 3)
print_find(root, 4)
print_find(root, 1)
print_find(root, 6)

print("remove 10")
root.remove_node(10)
print_find(root, 10)
print_find(root, 14)
print_find(root, 13)
