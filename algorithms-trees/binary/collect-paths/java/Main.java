import java.util.ArrayList;
import java.util.List;

public class Main {
    public static void main(String[] args) {
        var root = new BinaryTreeNode(8, null);
        root.left = new BinaryTreeNode(3, root);
        root.right = new BinaryTreeNode(10, root);
        root.left.left = new BinaryTreeNode(1, root.left);
        root.left.right = new BinaryTreeNode(6, root.left);

        var paths = BinaryPaths.collectPaths(root, List.of());
        for (var path : paths) {
            System.out.println(String.join(" ", path.stream().map(Object::toString).toList()));
        }
    }
}

class BinaryTreeNode {
    public BinaryTreeNode left;
    public BinaryTreeNode right;
    public BinaryTreeNode parent;
    public Integer value;

    public BinaryTreeNode(Integer value, BinaryTreeNode parent) {
        this.parent = parent;
        this.value = value;
    }
}

class BinaryPaths {
    static List<List<Integer>> collectPaths(BinaryTreeNode node, List<Integer> path) {
        if (node == null) {
            return new ArrayList<>();
        }
        var nextPath = new ArrayList<>(path);
        nextPath.add(node.value);
        if (node.left == null && node.right == null) {
            return new ArrayList<>(List.of(nextPath));
        }
        var result = collectPaths(node.left, nextPath);
        result.addAll(collectPaths(node.right, nextPath));
        return result;
    }
}
