public class Main {
    public static void main(String[] args) {
        System.out.println(App.sum(new int[] {1, 2, 3, 4})); // 10
    }
}

class App {
    public static int sum(int[] items) {
        var result = 0;

        for (var i = 0; i < items.length; i++) {
            result = result + items[i];
        }

        return result;
    }
}
