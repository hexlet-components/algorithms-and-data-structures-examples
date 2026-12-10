public class Main {
    public static void main(String[] args) {
        System.out.println(App.levenstein("вход", "вдох")); // 2
        System.out.println(App.levenstein("ввход", "выдох")); // 3
        System.out.println(App.levenstein("муха", "слон")); // 4
    }
}

class App {
    public static int levenstein(String word1, String word2) {
        var matrix = new int[word1.length() + 1][word2.length() + 1];

        for (var i = 0; i <= word2.length(); i++) {
            matrix[0][i] = i;
        }

        for (var i = 1; i <= word1.length(); i++) {
            matrix[i][0] = i;
        }

        for (var i = 1; i <= word1.length(); i++) {
            for (var j = 1; j <= word2.length(); j++) {
                var ins = 1 + matrix[i][j - 1];
                var del = 1 + matrix[i - 1][j];
                var sub = matrix[i - 1][j - 1];

                if (word1.charAt(i - 1) != word2.charAt(j - 1)) {
                    sub += 1;
                }

                matrix[i][j] = Math.min(ins, Math.min(del, sub));
            }
        }

        return matrix[word1.length()][word2.length()];
    }
}
