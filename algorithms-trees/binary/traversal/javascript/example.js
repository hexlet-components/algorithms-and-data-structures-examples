class BinaryTreeNode {
  constructor(value, parent) {
    this.left = null; // ссылка на левый дочерний узел
    this.right = null; // ссылка на правый дочерний
    this.parent = parent; // ссылка на родителя
    this.value = value; // полезная нагрузка
  }

  traverseRecursive(node) {
    if (node === null) {
      return;
    }

    console.log(`node = ${node.value}`);

    this.traverseRecursive(node.left);
    this.traverseRecursive(node.right);
  }

  traverseWithStack() {
    const stack = [this];

    while (stack.length > 0) {
      const currentNode = stack.pop();

      console.log(`node = ${currentNode.value}`);

      if (currentNode.right !== null) {
        stack.push(currentNode.right);
      }

      if (currentNode.left !== null) {
        stack.push(currentNode.left);
      }
    }
  }

  traverseWithQueue() {
    const queue = [this];

    while (queue.length > 0) {
      const currentNode = queue.shift();

      console.log(`node = ${currentNode.value}`);

      if (currentNode.left !== null) {
        queue.push(currentNode.left);
      }

      if (currentNode.right !== null) {
        queue.push(currentNode.right);
      }
    }
  }
}

const root = new BinaryTreeNode(8, null);
root.left = new BinaryTreeNode(3, root);
root.right = new BinaryTreeNode(10, root);
root.left.left = new BinaryTreeNode(1, root.left);
root.left.right = new BinaryTreeNode(6, root.left);

console.log("recursive");
root.traverseRecursive(root);
console.log("stack");
root.traverseWithStack();
console.log("queue");
root.traverseWithQueue();
