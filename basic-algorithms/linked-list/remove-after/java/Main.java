import java.util.*;

public class Main {
    static class DemoNode {
        int value;
        DemoNode next;

        DemoNode(int value, DemoNode next) {
            this.value = value;
            this.next = next;
        }
    }

    static DemoNode removeAfter(DemoNode previous) {
        DemoNode removed = previous.next;
        if (removed == null) {
            return null;
        }
        previous.next = removed.next;
        removed.next = null;
        return removed;
    }

    public static void main(String[] args) {
        List<String> lines = new ArrayList<>();
        DemoNode head = new DemoNode(10, new DemoNode(20, new DemoNode(30, null)));
        DemoNode removed = removeAfter(head);
        lines.add(Integer.toString(removed.value));
        lines.add(head.value + " " + head.next.value);
        lines.add(removed.next == null ? "detached" : "linked");
        lines.add(removeAfter(head.next) == null ? "none" : "removed");
        System.out.println(String.join("\n", lines));
    }
}
