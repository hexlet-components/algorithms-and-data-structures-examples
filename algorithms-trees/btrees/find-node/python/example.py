class BTreeNode:
    def __init__(self, value: int, parent: BTreeNode | None = None) -> None:
        self.leaf = (
            False  # Флаг, который показывает, что текущий узел является листовым
        )
        self.keys: list[int] = [value]  # Массив ключей (полезной нагрузки) узла
        self.parent = parent  # Ссылка на родителя
        self.children: list[BTreeNode] = []  # Массив дочерних узлов

    def find_node(self, value: int) -> BTreeNode | None:
        node = self
        while node:
            for i in range(len(node.keys)):
                if value == node.keys[i]:
                    return node
                if value < node.keys[i]:
                    if not node.leaf:
                        if i < len(
                            node.children
                        ):  # Проверяем, что индекс i не выходит за пределы массива
                            node = node.children[i]
                        else:
                            return None
                        break
                    else:
                        return None
                elif i == len(node.keys) - 1:
                    # лист или последний ключ без потомка: искать больше негде
                    if node.leaf:
                        return None

                    if i + 1 < len(
                        node.children
                    ):  # Проверяем, что индекс i + 1 не выходит за пределы массива
                        node = node.children[i + 1]
                    else:
                        return None
                    break
            else:
                break
        return None


root = BTreeNode(20)
root.keys = [20, 40]
for keys in [[5, 10], [25, 30], [45, 50]]:
    child = BTreeNode(keys[0], root)
    child.keys = keys
    child.leaf = True
    root.children.append(child)
for value in [20, 30, 35, 1, 50, 60]:
    print(int(root.find_node(value) is not None))
