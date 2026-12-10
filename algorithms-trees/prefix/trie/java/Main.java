import java.util.HashMap;
import java.util.Map;

public class Main {
    public static void main(String[] args) {
        var trie = new Trie((char) 0, null);
        trie.insert("car");
        trie.insert("cart");
        System.out.println(trie.findPrefix("ca").getWord());
        System.out.println(trie.findPrefix("car").getWord());
        System.out.println(
                (trie.contains("ca") ? 1 : 0)
                        + " "
                        + (trie.contains("car") ? 1 : 0)
                        + " "
                        + (trie.contains("cart") ? 1 : 0));
        trie.remove("car");
        trie.remove("dog");
        System.out.println((trie.contains("car") ? 1 : 0) + " " + (trie.contains("cart") ? 1 : 0));
        System.out.println(trie.findPrefix("cart").getWord());
    }
}

public class Trie {
    private char key;
    private Map<Character, Trie> children;
    private Trie parent;
    private boolean end;

    public Trie(char key, Trie parent) {
        this.key = key;
        this.children = new HashMap<>();
        this.parent = parent;
        this.end = false;
    }

    public String getWord() {
        StringBuilder output = new StringBuilder();
        Trie node = this;
        while (node.parent != null) {
            output.insert(0, node.key);
            node = node.parent;
        }
        return output.toString();
    }

    public boolean contains(String word) {
        Trie node = this;
        for (int i = 0; i < word.length(); i++) {
            char ch = word.charAt(i);
            if (node.children.containsKey(ch)) {
                node = node.children.get(ch);
            } else {
                return false;
            }
        }
        return node.end;
    }

    public void insert(String word) {
        Trie node = this;
        for (int i = 0; i < word.length(); i++) {
            char ch = word.charAt(i);
            if (!node.children.containsKey(ch)) {
                node.children.put(ch, new Trie(ch, node));
            }
            node = node.children.get(ch);
            if (i == word.length() - 1) {
                node.end = true;
            }
        }
    }

    public void remove(String word) {
        Trie node = this;
        removeWord(node, word, 0);
    }

    private boolean removeWord(Trie node, String word, int index) {
        if (index == word.length()) {
            if (!node.end) {
                return false;
            }
            node.end = false;

            // ветку отдаём родителю на удаление только если она опустела:
            // иначе с коротким словом пропадут и более длинные
            return node.children.isEmpty();
        }
        char ch = word.charAt(index);
        if (!node.children.containsKey(ch)) {
            return false;
        }
        if (removeWord(node.children.get(ch), word, index + 1)) {
            node.children.remove(ch);
            return !node.end && node.children.isEmpty();
        }
        return false;
    }

    public Trie findPrefix(String prefix) {
        Trie node = this;
        for (int i = 0; i < prefix.length(); i++) {
            char ch = prefix.charAt(i);
            if (!node.children.containsKey(ch)) {
                return null;
            }
            node = node.children.get(ch);
        }
        return node;
    }
}
