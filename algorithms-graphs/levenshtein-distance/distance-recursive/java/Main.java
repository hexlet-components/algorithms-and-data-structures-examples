import java.util.ArrayList;
import java.util.Collections;
import java.util.List;

public class Main {
    public static void main(String[] args) {
        System.out.println(App.distance("вход", "вдох")); // 2
        System.out.println(App.distance("ввход", "выдох")); // 3
        System.out.println(App.distance("муха", "слон")); // 4
    }
}

class App {
    public static int distance(String word1, String word2) {
        return recursive(word1, word2, 0, 0);
    }

    public static int recursive(String word1, String word2, int index1, int index2) {
        if (index1 == word1.length() && index2 == word2.length()) {
            return 0;
        }

        List<Integer> subDistances = new ArrayList<>();

        // Комментарии с вопросом — это конструкции с `if`
        // Алгоритм проверяет, можно ли сделать замену, вставку или удаление
        // Если можно, то код выполняется

        // Замена?
        if (index1 < word1.length() && index2 < word2.length()) {
            if (word1.charAt(index1) == word2.charAt(index2)) {
                subDistances.add(recursive(word1, word2, index1 + 1, index2 + 1));
            } else {
                subDistances.add(1 + recursive(word1, word2, index1 + 1, index2 + 1));
            }
        }

        // Удаление?
        if (index1 < word1.length()) {
            subDistances.add(1 + recursive(word1, word2, index1 + 1, index2));
        }

        // Вставка?
        if (index2 < word2.length()) {
            subDistances.add(1 + recursive(word1, word2, index1, index2 + 1));
        }

        return Collections.min(subDistances);
    }
}
