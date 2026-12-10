public class Main {
    public static void main(String[] args) {
        System.out.println(App.isPrime(1)); // false
        System.out.println(App.isPrime(2)); // true
        System.out.println(App.isPrime(15)); // false
        System.out.println(App.isPrime(17)); // true
        System.out.println(App.isPrime(97)); // true
    }
}

class App {
    public static boolean isPrime(int n) {
        if (n < 2) {
            return false;
        }

        for (var i = 2; i < n; i++) {
            if (n % i == 0) {
                return false;
            }
        }

        return true;
    }
}
