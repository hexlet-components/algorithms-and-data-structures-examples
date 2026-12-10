import java.util.Objects;

public class Main {
    static void printFind(BinaryTreeNode root, int value) {
        var node = root.findNode(value);
        System.out.println("find " + value + " " + (node == null ? "null" : node.value));
    }

    public static void main(String[] args) {
        var root = new BinaryTreeNode(8, null);
        for (var value : new int[] {3, 10, 1, 6, 14, 4, 7, 13}) {
            root.insertNode(value);
        }

        printFind(root, 6);
        printFind(root, 5);
        printFind(root, 13);

        System.out.println("remove 3");
        root.removeNode(3);
        printFind(root, 3);
        printFind(root, 4);
        printFind(root, 1);
        printFind(root, 6);

        System.out.println("remove 10");
        root.removeNode(10);
        printFind(root, 10);
        printFind(root, 14);
        printFind(root, 13);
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

    public BinaryTreeNode findNode(Integer value) {
        BinaryTreeNode node = this;
        while (node != null) {
            if (Objects.equals(value, node.value)) {
                return node;
            }
            if (value < node.value) {
                node = node.left;
            } else {
                node = node.right;
            }
        }

        return null;
    }

    public void insertNode(int value) {
        insertNode(value, this);
    }

    private void insertNode(int value, BinaryTreeNode parentNode) {
        if (value < parentNode.value) {
            if (parentNode.left == null) {
                parentNode.left = new BinaryTreeNode(value, parentNode);
            } else {
                insertNode(value, parentNode.left);
            }
        }
        if (value > parentNode.value) {
            if (parentNode.right == null) {
                parentNode.right = new BinaryTreeNode(value, parentNode);
            } else {
                insertNode(value, parentNode.right);
            }
        }
    }

    public BinaryTreeNode removeNode(int value) {
        return removeNode(value, this);
    }

    private BinaryTreeNode removeNode(int value, BinaryTreeNode node) {
        if (node == null) {
            return null;
        }

        if (value < node.value) {
            node.left = removeNode(value, node.left);

            return node;
        }

        if (value > node.value) {
            node.right = removeNode(value, node.right);

            return node;
        }

        if (node.left == null) {
            return node.right;
        }

        if (node.right == null) {
            return node.left;
        }

        BinaryTreeNode original = node;
        node = node.right;
        while (node.left != null) {
            node = node.left;
        }

        node.right = removeMin(original.right);
        node.left = original.left;

        return node;
    }

    // из правого поддерева убирается тот самый минимальный узел, который встал
    // на место удалённого: иначе он остаётся ссылкой сам на себя
    private BinaryTreeNode removeMin(BinaryTreeNode node) {
        if (node.left == null) {
            return node.right;
        }

        node.left = removeMin(node.left);

        return node;
    }
}
