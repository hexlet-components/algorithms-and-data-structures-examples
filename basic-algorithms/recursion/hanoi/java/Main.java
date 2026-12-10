public class Main {
    public static void main(String[] args) {
        App.hanoi(4, 1, 2);
        // => с 1 на 3
        // => с 1 на 2
        // => с 3 на 2
        // => с 1 на 3
        // => с 2 на 1
        // => с 2 на 3
        // => с 1 на 3
        // => с 1 на 2
        // => с 3 на 2
        // => с 3 на 1
        // => с 2 на 1
        // => с 3 на 2
        // => с 1 на 3
        // => с 1 на 2
        // => с 3 на 2
    }
}

class App {
    public static void hanoi(int height, int from, int to) {
        if (height == 1) {
            System.out.println(String.format("с %d на %d", from, to));
            return;
        }

        var temporary = 6 - from - to;
        hanoi(height - 1, from, temporary);
        System.out.println(String.format("с %d на %d", from, to));
        hanoi(height - 1, temporary, to);
    }
}
