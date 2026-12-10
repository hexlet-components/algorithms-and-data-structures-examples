import java.util.List;

public class Main {
    public static void main(String[] args) {
        List<Integer> items = List.of(-3, -1, 1, 3, 5, 7, 9, 11);
        System.out.println(App.binarySearch(items, 100)); // -1
        System.out.println(App.binarySearch(items, -1)); // 1
        System.out.println(App.binarySearch(items, 7)); // 5
    }
}

class App {
    public static int binarySearch(List<Integer> items, int value) {
        var left = 0;
        var right = items.size() - 1;

        while (left <= right) {
            var middle = (left + right) / 2;

            if (value == items.get(middle)) {
                return middle;
            }

            if (value < items.get(middle)) {
                right = middle - 1;
            } else {
                left = middle + 1;
            }
        }

        return -1;
    }
}
