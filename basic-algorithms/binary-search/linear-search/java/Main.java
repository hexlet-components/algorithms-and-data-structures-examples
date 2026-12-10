import java.util.List;

public class Main {
    public static void main(String[] args) {
        System.out.println(App.isStopWord("итого"));
        System.out.println(App.isStopWord("привет"));
    }
}

class App {

    private static List<String> stopWords =
            List.of("ее", "на", "по", "со", "же", "браво", "всего", "я", "итого");

    public static boolean isStopWord(String candidate) {
        for (String word : stopWords) {
            if (word.equals(candidate)) {
                return true;
            }
        }

        return false;
    }
}
