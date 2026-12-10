import java.util.List;

public class Main {
    public static void main(String[] args) {
        System.out.println(App.isStopWord("вас"));
        System.out.println(App.isStopWord("привет"));
    }
}

class App {

    private static List<String> stopWords =
            List.of(
                    "а", "без", "ближе", "браво", "бы", "вам", "вас", "весь", "во", "все", "всего",
                    "вы");

    public static boolean isStopWord(String candidate) {
        // индекс первого элемента области поиска
        var first = 0;
        // индекс последнего элемента области поиска
        var last = stopWords.size() - 1;

        // пока область поиска не пуста
        while (first <= last) {
            // индекс среднего элемента области поиска
            var middle = (first + last) / 2;

            if (candidate.equals(stopWords.get(middle))) {
                // если нашли слово-кандидат, поиск завершается удачно
                return true;
            }

            if (candidate.compareTo(stopWords.get(middle)) < 0) {
                // если кандидат меньше, отбрасываем правую половину
                last = middle - 1;
            } else {
                // если кандидат больше, отбрасываем левую половину
                first = middle + 1;
            }
        }

        return false;
    }
}
