public class Main {
    public static void main(String[] args) {
        int[] items = {
            5, 20, 28, 32, 33, 39, 41, 44, 54, 55, 56, 58, 63, 64, 66, 76, 77, 86, 93, 96
        };
        System.out.println(App.sortedMinimum(items)); // 5
    }
}

class App {
    public static int sortedMinimum(int[] sortedItems) {
        return sortedItems[0];
    }
}
