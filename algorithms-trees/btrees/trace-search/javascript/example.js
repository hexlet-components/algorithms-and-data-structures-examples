class BTreeNode {
  constructor(value, parent) {
    this.leaf = false; // Флаг, который показывает, что текущий узел является листовым
    this.keys = [value]; // Массив ключей (полезной нагрузки) узла
    this.parent = parent; // Ссылка на родителя
    this.children = []; // Массив дочерних узлов
  }
}

const traceSearch = (node, value) => {
  while (node !== null) {
    let index = 0;
    while (index < node.keys.length && node.keys[index] < value) {
      index += 1;
    }
    console.log(node.keys.join(","), index);
    if (index < node.keys.length && node.keys[index] === value) {
      return true;
    }
    if (node.leaf) {
      return false;
    }
    node = node.children[index];
  }
  return false;
};

const root = new BTreeNode(20, null);
root.keys = [20, 40];
for (const keys of [
  [5, 10],
  [25, 30],
  [45, 50],
]) {
  const child = new BTreeNode(keys[0], root);
  child.keys = keys;
  child.leaf = true;
  root.children.push(child);
}
const found30 = traceSearch(root, 30);
console.log(Number(found30));
const found35 = traceSearch(root, 35);
console.log(Number(found35));
