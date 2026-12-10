import java.util.Arrays;

public class Main {
    public static void main(String[] args) {
        int[] items = {2, 3, 4, 3, 1, 2, 4, 5, 1, 2};
        App.selectionSort(items);
        System.out.println(Arrays.toString(items));
    }
}

class App {
    public static void selectionSort(int[] items) {
        for (var i = 0; i < items.length - 1; i++) {
            var indexMin = i;
            for (var j = i + 1; j < items.length; j++) {
                if (items[j] < items[indexMin]) {
                    indexMin = j;
                }
            }

            var temporary = items[i];
            items[i] = items[indexMin];
            items[indexMin] = temporary;
        }
    }
}
