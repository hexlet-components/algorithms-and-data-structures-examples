class BTreeNode {
  constructor(value, parent) {
    this.leaf = false; // Флаг, который показывает, что текущий узел является листовым
    this.keys = [value]; // Массив ключей (полезной нагрузки) узла
    this.parent = parent; // Ссылка на родителя
    this.children = []; // Массив дочерних узлов
  }

  findNode(value) {
    let node = this;
    while (node) {
      // Проходимся по всем узлам
      for (let i = 0; i < node.keys.length; i++) {
        // Проверяем ключи
        if (value === node.keys[i]) {
          return node;
        }
        if (value < node.keys[i]) {
          if (!node.leaf) {
            if (i < node.children.length) {
              node = node.children[i];
            } else {
              return null;
            }
            break;
          } else {
            return null;
          }
        } else if (i === node.keys.length - 1) {
          // лист или последний ключ без потомка: искать больше негде
          if (node.leaf || i + 1 >= node.children.length) {
            return null;
          }

          node = node.children[i + 1];
          break;
        }
      }
    }
    return null;
  }
}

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
for (const value of [20, 30, 35, 1, 50, 60]) {
  console.log(Number(root.findNode(value) !== null));
}
