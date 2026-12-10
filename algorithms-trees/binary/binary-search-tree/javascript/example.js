class BinaryTreeNode {
  constructor(value, parent) {
    this.left = null; // ссылка на левый дочерний узел
    this.right = null; // ссылка на правый дочерний
    this.parent = parent; // ссылка на родителя
    this.value = value; // полезная нагрузка
  }

  findNode(value) {
    let node = this;
    while (node) {
      if (value == node.value) {
        return node;
      }
      if (value < node.value) {
        node = node.left;
      } else {
        node = node.right;
      }
    }

    return null;
  }

  insertNode(value) {
    return this.#insertNode(value, this);
  }

  #insertNode(value, parentNode) {
    if (value < parentNode.value) {
      if (parentNode.left == null) {
        parentNode.left = new BinaryTreeNode(value, parentNode);
      } else {
        this.#insertNode(value, parentNode.left);
      }
    }
    if (value > parentNode.value) {
      if (parentNode.right == null) {
        parentNode.right = new BinaryTreeNode(value, parentNode);
      } else {
        this.#insertNode(value, parentNode.right);
      }
    }
  }

  removeNode(value) {
    return this.#removeNode(value, this);
  }

  #removeNode(value, node) {
    if (node == null) return null;

    if (value < node.value) {
      node.left = this.#removeNode(value, node.left);

      return node;
    }

    if (value > node.value) {
      node.right = this.#removeNode(value, node.right);

      return node;
    }

    if (node.left == null) return node.right;
    if (node.right == null) return node.left;

    let original = node;
    node = node.right;
    while (node.left) {
      node = node.left;
    }

    node.right = this.#removeMin(original.right);
    node.left = original.left;

    return node;
  }

  #removeMin(node) {
    if (node.left === null) {
      return node.right;
    }
    node.left = this.#removeMin(node.left);
    return node;
  }
}

const printFind = (root, value) => {
  const node = root.findNode(value);
  console.log(`find ${value} ${node === null ? "null" : node.value}`);
};

const root = new BinaryTreeNode(8, null);
for (const value of [3, 10, 1, 6, 14, 4, 7, 13]) {
  root.insertNode(value);
}

printFind(root, 6);
printFind(root, 5);
printFind(root, 13);

console.log("remove 3");
root.removeNode(3);
printFind(root, 3);
printFind(root, 4);
printFind(root, 1);
printFind(root, 6);

console.log("remove 10");
root.removeNode(10);
printFind(root, 10);
printFind(root, 14);
printFind(root, 13);
