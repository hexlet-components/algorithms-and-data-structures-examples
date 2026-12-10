class AvlTreeNode {
  constructor(value, parent) {
    this.left = null; // ссылка на левый дочерний узел
    this.right = null; // ссылка на правый дочерний
    this.balanceFactor = 0; // показатель сбалансированности
    this.height = 1; // высота поддерева с единственным узлом
    this.parent = parent; // ссылка на родителя
    this.value = value; // полезная нагрузка
  }
}

const height = (node) => {
  return node === null ? 0 : node.height;
};

const updateNode = (node) => {
  node.height = 1 + Math.max(height(node.left), height(node.right));
  node.balanceFactor = height(node.left) - height(node.right);
};

const rotateRight = (node) => {
  const pivot = node.left;
  const parent = node.parent;
  node.left = pivot.right;
  if (node.left !== null) {
    node.left.parent = node;
  }
  pivot.right = node;
  pivot.parent = parent;
  node.parent = pivot;

  if (parent !== null) {
    if (parent.left === node) {
      parent.left = pivot;
    } else {
      parent.right = pivot;
    }
  }

  updateNode(node);
  updateNode(pivot);
  return pivot;
};

let root = new AvlTreeNode(40, null);
root.left = new AvlTreeNode(20, root);
root.right = new AvlTreeNode(50, root);
root.left.left = new AvlTreeNode(10, root.left);
root.left.right = new AvlTreeNode(30, root.left);
root.left.left.left = new AvlTreeNode(5, root.left.left);

updateNode(root.left.left);
updateNode(root.left);
updateNode(root);
console.log(root.value, root.balanceFactor);

root = rotateRight(root);
console.log(root.value, root.balanceFactor);
console.log(root.right.left.value, root.right.left.parent.value);
