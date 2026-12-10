class BinaryTreeNode:
    def __init__(self, value: str, parent: BinaryTreeNode | None = None) -> None:
        self.child1: BinaryTreeNode | None = None
        self.child2: BinaryTreeNode | None = None
        self.parent = parent
        self.value = value


root = BinaryTreeNode("A")
root.child1 = BinaryTreeNode("B", root)
root.child2 = BinaryTreeNode("C", root)
root.child1.child1 = BinaryTreeNode("D", root.child1)
root.child1.child2 = BinaryTreeNode("E", root.child1)

path: list[str] = []
node = root.child1.child2
while node is not None:
    path.append(node.value)
    node = node.parent
print(" ".join(path))
