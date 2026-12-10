class BinaryTreeNode {
  constructor(value, parent) {
    this.left = null; // ссылка на левый дочерний узел
    this.right = null; // ссылка на правый дочерний
    this.parent = parent; // ссылка на родителя
    this.value = value; // полезная нагрузка
  }
}

const collectPaths = (node, path = []) => {
  if (node === null) {
    return [];
  }
  const nextPath = [...path, node.value];
  if (node.left === null && node.right === null) {
    return [nextPath];
  }
  return [...collectPaths(node.left, nextPath), ...collectPaths(node.right, nextPath)];
};

const root = new BinaryTreeNode(8, null);
root.left = new BinaryTreeNode(3, root);
root.right = new BinaryTreeNode(10, root);
root.left.left = new BinaryTreeNode(1, root.left);
root.left.right = new BinaryTreeNode(6, root.left);

const paths = collectPaths(root);
for (const path of paths) {
  console.log(path.join(" "));
}
