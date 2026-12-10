class BinaryTreeNode:
    def __init__(self, value: int, parent: BinaryTreeNode | None = None) -> None:
        self.left: BinaryTreeNode | None = None  # ссылка на левый дочерний узел
        self.right: BinaryTreeNode | None = None  # ссылка на правый дочерний узел
        self.parent = parent  # ссылка на родителя
        self.value = value  # полезная нагрузка


def traverse_recursive(node: BinaryTreeNode | None) -> None:
    if node is not None:
        print(f"node = {node.value}")
        traverse_recursive(node.left)
        traverse_recursive(node.right)


def traverse_with_stack(root: BinaryTreeNode) -> None:
    stack = []
    stack.append(root)
    while len(stack) > 0:
        current_node = stack.pop()
        print(f"node = {current_node.value}")
        if current_node.right is not None:
            stack.append(current_node.right)
        if current_node.left is not None:
            stack.append(current_node.left)


def traverse_with_queue(root: BinaryTreeNode) -> None:
    queue = []
    queue.append(root)
    while len(queue) > 0:
        current_node = queue.pop(0)
        print(f"node = {current_node.value}")
        if current_node.left:
            queue.append(current_node.left)
        if current_node.right:
            queue.append(current_node.right)


root = BinaryTreeNode(8)
root.left = BinaryTreeNode(3, root)
root.right = BinaryTreeNode(10, root)
root.left.left = BinaryTreeNode(1, root.left)
root.left.right = BinaryTreeNode(6, root.left)

print("recursive")
traverse_recursive(root)
print("stack")
traverse_with_stack(root)
print("queue")
traverse_with_queue(root)
