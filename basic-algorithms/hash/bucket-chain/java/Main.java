import java.util.*;

public class Main {
    static class DemoEntry {
        int key;
        String value;
        DemoEntry next;

        DemoEntry(int key, String value, DemoEntry next) {
            this.key = key;
            this.value = value;
            this.next = next;
        }
    }

    static String lookup(DemoEntry[] buckets, int key) {
        DemoEntry current = buckets[key % buckets.length];
        while (current != null) {
            if (current.key == key) {
                return current.value;
            }
            current = current.next;
        }
        return "none";
    }

    public static void main(String[] args) {
        List<String> lines = new ArrayList<>();
        DemoEntry[] buckets = new DemoEntry[4];
        buckets[1] =
                new DemoEntry(1, "one", new DemoEntry(5, "five", new DemoEntry(9, "nine", null)));
        for (int key : new int[] {5, 13, 2}) {
            lines.add(lookup(buckets, key));
        }
        System.out.println(String.join("\n", lines));
    }
}
