import java.util.*;

public class Main {
    static int linearCount(int[] items, int target) {
        int checks = 0;
        for (int value : items) {
            checks++;
            if (value == target) {
                break;
            }
        }
        return checks;
    }

    static int binaryCount(int[] items, int target) {
        int first = 0, last = items.length - 1, checks = 0;
        while (first <= last) {
            int middle = first + (last - first) / 2;
            checks++;
            if (items[middle] == target) {
                break;
            }
            if (items[middle] < target) {
                first = middle + 1;
            } else {
                last = middle - 1;
            }
        }
        return checks;
    }

    public static void main(String[] args) {
        List<String> lines = new ArrayList<>();
        for (int size : new int[] {8, 16, 32}) {
            int[] items = new int[size];
            for (int i = 0; i < size; i++) {
                items[i] = i;
            }
            lines.add(size + " " + linearCount(items, size) + " " + binaryCount(items, size));
        }
        System.out.println(String.join("\n", lines));
    }
}
