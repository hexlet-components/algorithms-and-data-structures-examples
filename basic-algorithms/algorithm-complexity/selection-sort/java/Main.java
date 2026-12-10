import java.util.Arrays;

public class Main {
    public static void main(String[] args) {
        int[] items = {
            86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28
        };

        App.selectionSort(items);
        System.out.println(
                String.join(" ", Arrays.stream(items).mapToObj(String::valueOf).toList()));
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
