import java.util.ArrayList;
import java.util.List;
import java.util.Map;

public class Main {
    public static void main(String[] args) {
        List<Map<String, Integer>> points = new ArrayList<>();
        points.add(Map.of("x", 1, "y", 2));
        points.add(Map.of("x", 3, "y", 4));
        points.add(Map.of("x", 5, "y", 6));
        points.add(Map.of("x", 7, "y", 8));

        List<String> dimensions = List.of("x", "y");

        KDTreeNode tree = KDTreeNode.buildTree(points, 0, dimensions, null);

        System.out.println(tree.obj.get("x") + " " + tree.obj.get("y"));
        System.out.println(tree.left.obj.get("x") + " " + tree.left.obj.get("y"));
        System.out.println(tree.right.obj.get("x") + " " + tree.right.obj.get("y"));
        System.out.println(tree.left.left.obj.get("x") + " " + tree.left.left.obj.get("y"));
    }
}

class KDTreeNode {
    static final List<String> DIMENSIONS = List.of("x", "y");

    Map<String, Integer> obj;
    int dimension;
    KDTreeNode right;
    KDTreeNode left;
    KDTreeNode parent;

    KDTreeNode(Map<String, Integer> obj, int dimension, KDTreeNode parent) {
        this.parent = parent;
        this.obj = obj;
        this.dimension = dimension;
    }

    public static KDTreeNode buildTree(
            List<Map<String, Integer>> points,
            int depth,
            List<String> dimensions,
            KDTreeNode parent) {
        // Здесь выбираем, на какой оси проводим разбиение пространства
        var dim = depth % dimensions.size();
        int median;
        KDTreeNode node;

        if (points.size() == 0) {
            return null;
        }
        if (points.size() == 1) {
            return new KDTreeNode(points.get(0), dim, parent);
        }

        points.sort((a, b) -> a.get(dimensions.get(dim)) - b.get(dimensions.get(dim)));

        median = points.size() / 2; // Выбираем медиану и добавляем ее в дерево
        node = new KDTreeNode(points.get(median), dim, parent);

        // Правое и левое подпростанство продолжаем делить рекурсивно
        node.left = KDTreeNode.buildTree(points.subList(0, median), depth + 1, dimensions, node);
        node.right =
                KDTreeNode.buildTree(
                        points.subList(median + 1, points.size()), depth + 1, dimensions, node);

        return node;
    }
}
