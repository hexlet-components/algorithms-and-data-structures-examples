class BTreeNode:
    def __init__(self, value: int, parent: BTreeNode | None = None) -> None:
        self.leaf = (
            False  # Флаг, который показывает, что текущий узел является листовым
        )
        self.keys: list[int] = [value]  # Массив ключей (полезной нагрузки) узла
        self.parent = parent  # Ссылка на родителя
        self.children: list[BTreeNode] = []  # Массив дочерних узлов


def trace_search(node: BTreeNode | None, value: int) -> bool:
    while node is not None:
        index = 0
        while index < len(node.keys) and node.keys[index] < value:
            index += 1
        print(",".join(map(str, node.keys)), index)
        if index < len(node.keys) and node.keys[index] == value:
            return True
        if node.leaf:
            return False
        node = node.children[index]
    return False


root = BTreeNode(20)
root.keys = [20, 40]
for keys in [[5, 10], [25, 30], [45, 50]]:
    child = BTreeNode(keys[0], root)
    child.keys = keys
    child.leaf = True
    root.children.append(child)
found30 = trace_search(root, 30)
print(int(found30))
found35 = trace_search(root, 35)
print(int(found35))
