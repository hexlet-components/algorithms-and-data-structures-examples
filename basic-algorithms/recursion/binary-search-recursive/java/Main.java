import java.util.List;

public class Main {
    public static void main(String[] args) {
        List<Integer> items = List.of(-3, -1, 1, 3, 5, 7, 9, 11);
        System.out.println(App.binarySearch(items, 100, 0, items.size() - 1)); // -1
        System.out.println(App.binarySearch(items, -1, 0, items.size() - 1)); // 1
        System.out.println(App.binarySearch(items, 7, 0, items.size() - 1)); // 5
    }
}

class App {
    public static int binarySearch(List<Integer> items, int value, int left, int right) {
        if (left > right) {
            return -1;
        }

        var middle = (left + right) / 2;

        if (value == items.get(middle)) {
            return middle;
        }

        if (value < items.get(middle)) {
            return binarySearch(items, value, left, middle - 1);
        }

        return binarySearch(items, value, middle + 1, right);
    }
}
