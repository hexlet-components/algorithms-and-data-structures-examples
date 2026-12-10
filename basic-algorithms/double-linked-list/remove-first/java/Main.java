import java.util.*;

public class Main {
    static class DemoNode {
        int value;
        DemoNode previous, next;

        DemoNode(int value, DemoNode previous) {
            this.value = value;
            this.previous = previous;
        }
    }

    static class DemoList {
        DemoNode head, tail;

        int removeFirst() {
            if (head == null) {
                return -1;
            }
            DemoNode removed = head;
            head = removed.next;
            if (head == null) {
                tail = null;
            } else {
                head.previous = null;
            }
            removed.next = null;
            return removed.value;
        }
    }

    public static void main(String[] args) {
        List<String> lines = new ArrayList<>();
        DemoList list = new DemoList();
        list.head = new DemoNode(10, null);
        list.tail = new DemoNode(20, list.head);
        list.head.next = list.tail;
        lines.add(Integer.toString(list.removeFirst()));
        lines.add(list.head.value + " " + list.tail.value);
        if (list.head.previous != null) {
            throw new AssertionError("previous");
        }
        lines.add(Integer.toString(list.removeFirst()));
        lines.add(Integer.toString(list.removeFirst()));
        lines.add(list.head == null && list.tail == null ? "empty" : "broken");
        System.out.println(String.join("\n", lines));
    }
}
