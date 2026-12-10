import java.util.ArrayList;

public class Main {
    public static void main(String[] args) {
        var root = new BinaryTreeNode("A", null);
        root.child1 = new BinaryTreeNode("B", root);
        root.child2 = new BinaryTreeNode("C", root);
        root.child1.child1 = new BinaryTreeNode("D", root.child1);
        root.child1.child2 = new BinaryTreeNode("E", root.child1);

        var path = new ArrayList<String>();
        var node = root.child1.child2;
        while (node != null) {
            path.add(node.value.toString());
            node = node.parent;
        }
        System.out.println(String.join(" ", path));
    }
}

class BinaryTreeNode {
    public BinaryTreeNode child1 = null;
    public BinaryTreeNode child2 = null;
    public BinaryTreeNode parent;
    public Object value;

    BinaryTreeNode(Object value, BinaryTreeNode parent) {
        this.parent = parent;
        this.value = value;
    }
}
