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
        var found30 = BTreeTrace.traceSearch(root, 30);
        System.out.println(found30 ? 1 : 0);
        var found35 = BTreeTrace.traceSearch(root, 35);
        System.out.println(found35 ? 1 : 0);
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
}

class BTreeTrace {
    static boolean traceSearch(BTreeNode node, int value) {
        while (node != null) {
            int index = 0;
            while (index < node.keys.size() && node.keys.get(index) < value) {
                index += 1;
            }
            String keys = String.join(",", node.keys.stream().map(Object::toString).toList());
            System.out.println(keys + " " + index);
            if (index < node.keys.size() && node.keys.get(index) == value) {
                return true;
            }
            if (node.leaf) {
                return false;
            }
            node = node.children.get(index);
        }
        return false;
    }
}
