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

  static DIMENSIONS = ["x", "y"];

  insertNode(value) {
    if (this.hasPoint(value, this)) {
      return;
    }
    this.insertNodeHelper(value, this);
  }

  insertNodeHelper(value, parentNode) {
    const axis = KDTreeNode.DIMENSIONS[parentNode.dimension];
    const nextDimension = (parentNode.dimension + 1) % KDTreeNode.DIMENSIONS.length;

    if (value[axis] < parentNode.obj[axis]) {
      if (parentNode.left === null) {
        parentNode.left = new KDTreeNode(value, nextDimension, parentNode);
      } else {
        this.insertNodeHelper(value, parentNode.left);
      }

      return;
    }

    if (parentNode.right === null) {
      parentNode.right = new KDTreeNode(value, nextDimension, parentNode);
    } else {
      this.insertNodeHelper(value, parentNode.right);
    }
  }
  hasPoint(value, node) {
    if (node === null) {
      return false;
    }
    if (value.x === node.obj.x && value.y === node.obj.y) {
      return true;
    }
    const axis = KDTreeNode.DIMENSIONS[node.dimension];
    if (value[axis] < node.obj[axis]) {
      return this.hasPoint(value, node.left);
    }
    if (value[axis] > node.obj[axis]) {
      return this.hasPoint(value, node.right);
    }
    return this.hasPoint(value, node.left) || this.hasPoint(value, node.right);
  }

  removeNode(value) {
    return this._removePoint(value, this);
  }

  _findMin(node, dimension) {
    if (node === null) {
      return null;
    }
    if (node.dimension === dimension) {
      return node.left === null ? node : this._findMin(node.left, dimension);
    }
    const axis = KDTreeNode.DIMENSIONS[dimension];
    let best = node;
    for (const child of [node.left, node.right]) {
      const candidate = this._findMin(child, dimension);
      if (candidate !== null && candidate.obj[axis] < best.obj[axis]) {
        best = candidate;
      }
    }
    return best;
  }

  _removePoint(value, node) {
    if (node === null) {
      return null;
    }
    const axis = KDTreeNode.DIMENSIONS[node.dimension];
    if (value.x === node.obj.x && value.y === node.obj.y) {
      if (node.right !== null) {
        const replacement = this._findMin(node.right, node.dimension);
        node.obj = replacement.obj;
        node.right = this._removePoint(replacement.obj, node.right);
      } else if (node.left !== null) {
        const replacement = this._findMin(node.left, node.dimension);
        node.obj = replacement.obj;
        node.right = this._removePoint(replacement.obj, node.left);
        node.left = null;
      } else {
        return null;
      }
    } else {
      if (value[axis] <= node.obj[axis]) {
        node.left = this._removePoint(value, node.left);
      }
      if (value[axis] >= node.obj[axis]) {
        node.right = this._removePoint(value, node.right);
      }
    }
    if (node.left !== null) {
      node.left.parent = node;
    }
    if (node.right !== null) {
      node.right.parent = node;
    }
    return node;
  }

  metric(a, b) {
    return Math.hypot(a.x - b.x, a.y - b.y);
  }

  nearestSearch(point, node, bestNodes, maxNodes) {
    if (node === null || maxNodes <= 0) {
      return;
    }
    const distance = this.metric(point, node.obj);
    bestNodes.push([node.obj, distance]);
    bestNodes.sort((a, b) => a[1] - b[1]);
    if (bestNodes.length > maxNodes) {
      bestNodes.pop();
    }

    const axis = KDTreeNode.DIMENSIONS[node.dimension];
    const delta = point[axis] - node.obj[axis];
    const bestChild = delta < 0 ? node.left : node.right;
    const otherChild = delta < 0 ? node.right : node.left;
    this.nearestSearch(point, bestChild, bestNodes, maxNodes);
    if (bestNodes.length < maxNodes || Math.abs(delta) <= bestNodes[bestNodes.length - 1][1]) {
      this.nearestSearch(point, otherChild, bestNodes, maxNodes);
    }
  }
}

const points = [
  { x: 5, y: 5 },
  { x: 3, y: 4 },
  { x: 7, y: 2 },
  { x: 6, y: 8 },
  { x: 8, y: 6 },
];
let tree = KDTreeNode.buildTree(points, 0, ["x", "y"], null);
tree = tree.removeNode({ x: 6, y: 99 });
console.log(tree.obj.x, tree.obj.y, tree.dimension);
tree = tree.removeNode({ x: 6, y: 8 });
console.log(tree.obj.x, tree.obj.y, tree.dimension);
tree.insertNode({ x: 6, y: 1 });
const best = [];
tree.nearestSearch({ x: 6, y: 0 }, tree, best, 1);
console.log(best[0][0].x, best[0][0].y);
