import java.util.*;

public class Main {
    static int bubbleCount(int[] items) {
        int comparisons = 0;
        for (int end = items.length - 1; end > 0; end--) {
            boolean swapped = false;
            for (int i = 0; i < end; i++) {
                comparisons++;
                if (items[i] > items[i + 1]) {
                    int temporary = items[i];
                    items[i] = items[i + 1];
                    items[i + 1] = temporary;
                    swapped = true;
                }
            }
            if (!swapped) {
                break;
            }
        }
        return comparisons;
    }

    public static void main(String[] args) {
        List<String> lines = new ArrayList<>();
        for (int[] items : new int[][] {{1, 2, 3, 4}, {4, 3, 2, 1}, {2, 1, 2, 1}}) {
            lines.add(Integer.toString(bubbleCount(items)));
        }
        System.out.println(String.join("\n", lines));
    }
}
