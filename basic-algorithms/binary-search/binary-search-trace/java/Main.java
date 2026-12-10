import java.util.*;

public class Main {
    static int traceSearch(String[] items, String target, List<String> trace) {
        int first = 0;
        int last = items.length - 1;
        while (first <= last) {
            int middle = first + (last - first) / 2;
            trace.add(first + " " + last + " " + middle + " " + items[middle]);
            if (items[middle].equals(target)) {
                return middle;
            }
            if (items[middle].compareTo(target) < 0) {
                first = middle + 1;
            } else {
                last = middle - 1;
            }
        }
        return -1;
    }

    public static void main(String[] args) {
        List<String> lines = new ArrayList<>();
        String[] items = {"ant", "bee", "cat", "dog", "fox"};
        lines.add(Integer.toString(traceSearch(items, "dog", lines)));
        lines.add(Integer.toString(traceSearch(items, "cow", lines)));
        lines.add(Integer.toString(traceSearch(new String[0], "dog", lines)));
        System.out.println(String.join("\n", lines));
    }
}
