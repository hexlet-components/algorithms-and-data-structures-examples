public class Main {
    public static void main(String[] args) {
        int[] items = {
            86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28
        };
        System.out.println(App.average(items)); // 54.3
    }
}

class App {
    public static double average(int[] items) {
        double sum = 0;

        for (var i = 0; i < items.length; i++) {
            sum = sum + items[i];
        }

        return sum / items.length;
    }
}
