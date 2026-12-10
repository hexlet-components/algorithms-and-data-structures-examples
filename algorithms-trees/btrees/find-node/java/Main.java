import java.util.ArrayList;
import java.util.List;

public class Main {
    public static void main(String[] args) {
        var root = new BTreeNode(20, null);
        root.keys = new ArrayList<>(List.of(20, 40));
        for (var keys : List.of(List.of(5, 10), List.of(25, 30), List.of(45, 50))) {
            var child = new BTreeNode(keys.get(0), root);
            child.keys = new ArrayList<>(keys);
            child.leaf = true;
            root.children.add(child);
        }
        for (var value : List.of(20, 30, 35, 1, 50, 60)) {
            System.out.println(root.findNode(value) != null ? 1 : 0);
        }
    }
}

public class BTreeNode {
    public boolean leaf; // Флаг показывает, что текущий узел является листовым
    public List<Integer> keys; // Массив ключей (полезной нагрузки) узла
    public BTreeNode parent; // Ссылка на родителя
    public List<BTreeNode> children; // Массив дочерних узлов

    public BTreeNode(int value, BTreeNode parent) {
        this.leaf = false;
        this.keys = new ArrayList<>();
        this.keys.add(value);
        this.parent = parent;
        this.children = new ArrayList<>();
    }

    public BTreeNode findNode(int value) {
        BTreeNode node = this;
        while (node != null) {
            for (int i = 0; i < node.keys.size(); i++) {
                if (value == node.keys.get(i)) {
                    return node;
                }
                if (value < node.keys.get(i)) {
                    if (!node.leaf) {
                        if (i < node.children.size()) {
                            node = node.children.get(i);
                        } else {
                            return null;
                        }
                        break;
                    } else {
                        return null;
                    }
                } else if (i == node.keys.size() - 1) {
                    // лист или последний ключ без потомка: искать больше негде
                    if (node.leaf) {
                        return null;
                    }

                    if (i + 1 < node.children.size()) {
                        node = node.children.get(i + 1);
                    } else {
                        return null;
                    }
                    break;
                }
            }
        }
        return null;
    }
}
