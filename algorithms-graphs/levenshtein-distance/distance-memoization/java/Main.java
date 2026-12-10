import java.util.ArrayList;
import java.util.Collections;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public class Main {
    public static void main(String[] args) {
        System.out.println(App.fastDistance("вход", "вдох")); // 2
        System.out.println(App.fastDistance("ввход", "выдох")); // 3
        System.out.println(App.fastDistance("муха", "слон")); // 4
    }
}

class App {
    public static int fastDistance(String word1, String word2) {
        return fastRecursive(word1, word2, 0, 0, new HashMap<>());
    }

    public static int fastRecursive(
            String word1, String word2, int index1, int index2, Map<String, Integer> cache) {
        if (index1 == word1.length() && index2 == word2.length()) {
            return 0;
        }

        var key = index1 + ":" + index2;

        if (cache.containsKey(key)) {
            return cache.get(key);
        }

        List<Integer> subDistances = new ArrayList<>();

        if (index1 < word1.length() && index2 < word2.length()) {
            if (word1.charAt(index1) == word2.charAt(index2)) {
                subDistances.add(fastRecursive(word1, word2, index1 + 1, index2 + 1, cache));
            } else {
                subDistances.add(1 + fastRecursive(word1, word2, index1 + 1, index2 + 1, cache));
            }
        }

        if (index1 < word1.length()) {
            subDistances.add(1 + fastRecursive(word1, word2, index1 + 1, index2, cache));
        }

        if (index2 < word2.length()) {
            subDistances.add(1 + fastRecursive(word1, word2, index1, index2 + 1, cache));
        }

        cache.put(key, Collections.min(subDistances));

        return cache.get(key);
    }
}
