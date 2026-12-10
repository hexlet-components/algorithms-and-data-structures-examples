import java.util.ArrayList;
import java.util.Comparator;
import java.util.List;
import java.util.Map;

public class Main {
    public static void main(String[] args) {
        var points =
                new ArrayList<>(
                        List.of(
                                Map.of("x", 5, "y", 5),
                                Map.of("x", 3, "y", 4),
                                Map.of("x", 7, "y", 2),
                                Map.of("x", 6, "y", 8),
                                Map.of("x", 8, "y", 6)));
        var tree = KDTreeNode.buildTree(points, 0, List.of("x", "y"), null);
        tree = tree.removeNode(Map.of("x", 6, "y", 99));
        System.out.println(tree.obj.get("x") + " " + tree.obj.get("y") + " " + tree.dimension);
        tree = tree.removeNode(Map.of("x", 6, "y", 8));
        System.out.println(tree.obj.get("x") + " " + tree.obj.get("y") + " " + tree.dimension);
        tree.insertNode(Map.of("x", 6, "y", 1));
        var best = new ArrayList<Map.Entry<Map<String, Integer>, Double>>();
        tree.nearestSearch(Map.of("x", 6, "y", 0), tree, best, 1);
        System.out.println(best.get(0).getKey().get("x") + " " + best.get(0).getKey().get("y"));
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

    public void insertNode(Map<String, Integer> value) {
        if (hasPoint(value, this)) {
            return;
        }
        insertNode(value, this);
    }

    private void insertNode(Map<String, Integer> value, KDTreeNode parentNode) {
        var axis = DIMENSIONS.get(parentNode.dimension);
        var nextDimension = (parentNode.dimension + 1) % DIMENSIONS.size();

        if (value.get(axis) < parentNode.obj.get(axis)) {
            if (parentNode.left == null) {
                parentNode.left = new KDTreeNode(value, nextDimension, parentNode);
            } else {
                insertNode(value, parentNode.left);
            }

            return;
        }

        if (parentNode.right == null) {
            parentNode.right = new KDTreeNode(value, nextDimension, parentNode);
        } else {
            insertNode(value, parentNode.right);
        }
    }

    private boolean hasPoint(Map<String, Integer> value, KDTreeNode node) {
        if (node == null) {
            return false;
        }
        if (value.get("x").equals(node.obj.get("x")) && value.get("y").equals(node.obj.get("y"))) {
            return true;
        }
        var axis = DIMENSIONS.get(node.dimension);
        if (value.get(axis) < node.obj.get(axis)) {
            return hasPoint(value, node.left);
        }
        if (value.get(axis) > node.obj.get(axis)) {
            return hasPoint(value, node.right);
        }
        return hasPoint(value, node.left) || hasPoint(value, node.right);
    }

    public KDTreeNode removeNode(Map<String, Integer> value) {
        return removePoint(value, this);
    }

    private KDTreeNode findMin(KDTreeNode node, int dimension) {
        if (node == null) {
            return null;
        }
        if (node.dimension == dimension) {
            return node.left == null ? node : findMin(node.left, dimension);
        }
        var axis = DIMENSIONS.get(dimension);
        var best = node;
        for (var child : new KDTreeNode[] {node.left, node.right}) {
            var candidate = findMin(child, dimension);
            if (candidate != null && candidate.obj.get(axis) < best.obj.get(axis)) {
                best = candidate;
            }
        }
        return best;
    }

    private KDTreeNode removePoint(Map<String, Integer> value, KDTreeNode node) {
        if (node == null) {
            return null;
        }
        var axis = DIMENSIONS.get(node.dimension);
        if (value.get("x").equals(node.obj.get("x")) && value.get("y").equals(node.obj.get("y"))) {
            if (node.right != null) {
                var replacement = findMin(node.right, node.dimension);
                node.obj = replacement.obj;
                node.right = removePoint(replacement.obj, node.right);
            } else if (node.left != null) {
                var replacement = findMin(node.left, node.dimension);
                node.obj = replacement.obj;
                node.right = removePoint(replacement.obj, node.left);
                node.left = null;
            } else {
                return null;
            }
        } else {
            if (value.get(axis) <= node.obj.get(axis)) {
                node.left = removePoint(value, node.left);
            }
            if (value.get(axis) >= node.obj.get(axis)) {
                node.right = removePoint(value, node.right);
            }
        }
        if (node.left != null) {
            node.left.parent = node;
        }
        if (node.right != null) {
            node.right.parent = node;
        }
        return node;
    }

    double metric(Map<String, Integer> point1, Map<String, Integer> point2) {
        return Math.sqrt(
                Math.pow(point1.get("x") - point2.get("x"), 2)
                        + Math.pow(point1.get("y") - point2.get("y"), 2));
    }

    void nearestSearch(
            Map<String, Integer> point,
            KDTreeNode node,
            List<Map.Entry<Map<String, Integer>, Double>> bestNodes,
            int maxNodes) {
        if (node == null || maxNodes <= 0) {
            return; // Достигнут конец дерева
        }

        // Расстояние между искомой точкой и текущим узлом дерева
        var ownDistance = metric(point, node.obj);

        if (bestNodes.size() < maxNodes
                || ownDistance < bestNodes.get(bestNodes.size() - 1).getValue()) {
            if (bestNodes.size() == maxNodes) {
                bestNodes.remove(
                        bestNodes.size()
                                - 1); // Удаляем последний, если список лучших узлов заполнен
            }

            bestNodes.add(Map.entry(node.obj, ownDistance));
            bestNodes.sort(
                    Comparator.comparingDouble(Map.Entry::getValue)); // Сортируем по расстоянию
        }

        var axis = DIMENSIONS.get(node.dimension);

        // Расстояние до секущей линии узла. Если оно меньше худшего из найденных,
        // сосед ближе может лежать и во втором поддереве
        var axisDistance = Math.abs(point.get(axis) - node.obj.get(axis));

        KDTreeNode bestChild;
        KDTreeNode otherChild;

        if (point.get(axis) < node.obj.get(axis)) {
            bestChild = node.left;
            otherChild = node.right;
        } else {
            bestChild = node.right;
            otherChild = node.left;
        }

        nearestSearch(
                point, bestChild, bestNodes, maxNodes); // Рекурсивно ищем в ближайшем поддереве

        if (bestNodes.size() < maxNodes
                || axisDistance <= bestNodes.get(bestNodes.size() - 1).getValue()) {
            nearestSearch(
                    point,
                    otherChild,
                    bestNodes,
                    maxNodes); // Поиск в другом поддереве, если необходимо
        }
    }
}
