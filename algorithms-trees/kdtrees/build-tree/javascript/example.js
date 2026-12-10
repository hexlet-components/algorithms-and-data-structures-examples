class KDTreeNode {
  constructor(obj, dimension, parent) {
    this.obj = obj;
    this.dimension = dimension;
    this.right = null;
    this.left = null;
    this.parent = parent;
  }

  static buildTree(points, depth, dimensions, parent) {
    let dim = depth % dimensions.length;
    let median, node;

    if (points.length === 0) {
      return null;
    }
    if (points.length === 1) {
      return new KDTreeNode(points[0], dim, parent);
    }

    points.sort(function (a, b) {
      return a[dimensions[dim]] - b[dimensions[dim]];
    });

    median = Math.floor(points.length / 2);
    node = new KDTreeNode(points[median], dim, parent);

    node.left = KDTreeNode.buildTree(points.slice(0, median), depth + 1, dimensions, node);
    node.right = KDTreeNode.buildTree(points.slice(median + 1), depth + 1, dimensions, node);

    return node;
  }
}

const points = [
  { x: 1, y: 2 },
  { x: 3, y: 4 },
  { x: 5, y: 6 },
  { x: 7, y: 8 },
];

const tree = KDTreeNode.buildTree(points, 0, ["x", "y"], null);
console.log(tree.obj.x, tree.obj.y);
console.log(tree.left.obj.x, tree.left.obj.y);
console.log(tree.right.obj.x, tree.right.obj.y);
console.log(tree.left.left.obj.x, tree.left.left.obj.y);
