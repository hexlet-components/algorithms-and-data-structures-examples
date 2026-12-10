class BinaryTreeNode {
  constructor(value, parent) {
    this.child1 = null;
    this.child2 = null;
    this.parent = parent;
    this.value = value;
  }
}

const root = new BinaryTreeNode("A", null);
root.child1 = new BinaryTreeNode("B", root);
root.child2 = new BinaryTreeNode("C", root);
root.child1.child1 = new BinaryTreeNode("D", root.child1);
root.child1.child2 = new BinaryTreeNode("E", root.child1);

const path = [];
let node = root.child1.child2;
while (node !== null) {
  path.push(node.value);
  node = node.parent;
}
console.log(path.join(" "));
