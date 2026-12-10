import java.util.List;

public class Main {
    public static int sum(Iterable<Object> items) {
        int result = 0;
        for (Object item : items) {
            result += (int) item;
        }
        return result;
    }

    public static void main(String[] args) {
        System.out.println(sum(List.of(1, 2, 3, 4))); // => 10
        if (sum(List.of(1, 2, 3, 4)) != 10) {
            throw new AssertionError("sum");
        }
    }
}
