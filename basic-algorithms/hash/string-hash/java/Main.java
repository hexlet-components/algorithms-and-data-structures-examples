public class Main {
    public static void main(String[] args) {
        System.out.println(App.hash("Мадрид")); // 792876
        System.out.println(App.hash("Москва")); // 399671
        System.out.println(App.hash("Минск")); // 857356
    }
}

class App {
    public static int hash(String s) {
        var k = 65537L;
        var m = (int) Math.pow(2, 20);

        var result = 0L;
        var power = 1L;

        for (var i = 0; i < s.length(); i++) {
            result = (result + power * s.charAt(i)) % m;
            power = (power * k) % m;
        }

        return (int) result;
    }
}
