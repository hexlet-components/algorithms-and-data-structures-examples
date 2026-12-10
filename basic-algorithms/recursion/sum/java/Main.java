public class Main {
    public static void main(String[] args) {
        System.out.println(App.sum(100)); // 5050
    }
}

class App {
    public static int sum(int n) {
        if (n == 1) {
            return 1;
        }

        return n + sum(n - 1);
    }
}
