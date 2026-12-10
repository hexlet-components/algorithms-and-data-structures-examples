public class Main {
    public static void main(String[] args) {
        var capital = "Мадрид";
        for (var i = 0; i < capital.length(); i++) {
            System.out.println((int) capital.charAt(i));
        }
        // => 1052
        // => 1072
        // => 1076
        // => 1088
        // => 1080
        // => 1076
    }
}
