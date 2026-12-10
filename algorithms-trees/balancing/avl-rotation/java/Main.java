public class Main {
    public static void main(String[] args) {
        var root = new AvlTreeNode(40, null);
        root.left = new AvlTreeNode(20, root);
        root.right = new AvlTreeNode(50, root);
        root.left.left = new AvlTreeNode(10, root.left);
        root.left.right = new AvlTreeNode(30, root.left);
        root.left.left.left = new AvlTreeNode(5, root.left.left);

        AvlRotation.updateNode(root.left.left);
        AvlRotation.updateNode(root.left);
        AvlRotation.updateNode(root);
        System.out.println(root.value + " " + root.balanceFactor);

        root = AvlRotation.rotateRight(root);
        System.out.println(root.value + " " + root.balanceFactor);
        System.out.println(root.right.left.value + " " + root.right.left.parent.value);
    }
}

class AvlTreeNode {
    public AvlTreeNode left = null; // ссылка на левый дочерний узел
    public AvlTreeNode right = null; // ссылка на правый дочерний
    public int balanceFactor = 0; // показатель сбалансированности
    public int height = 1; // высота поддерева с единственным узлом
    public AvlTreeNode parent; // ссылка на родителя
    public Object value; // полезная нагрузка

    AvlTreeNode(Object value, AvlTreeNode parent) {
        this.parent = parent;
        this.value = value;
    }
}

class AvlRotation {
    static int height(AvlTreeNode node) {
        return node == null ? 0 : node.height;
    }

    static void updateNode(AvlTreeNode node) {
        node.height = 1 + Math.max(height(node.left), height(node.right));
        node.balanceFactor = height(node.left) - height(node.right);
    }

    static AvlTreeNode rotateRight(AvlTreeNode node) {
        var pivot = node.left;
        var parent = node.parent;
        node.left = pivot.right;
        if (node.left != null) {
            node.left.parent = node;
        }
        pivot.right = node;
        pivot.parent = parent;
        node.parent = pivot;

        if (parent != null) {
            if (parent.left == node) {
                parent.left = pivot;
            } else {
                parent.right = pivot;
            }
        }

        updateNode(node);
        updateNode(pivot);
        return pivot;
    }
}
