import java.util.*;

public class Main {
    static boolean balanced(String text) {
        Deque<Character> stack = new ArrayDeque<>();
        String opening = "([{", closing = ")]}";
        for (char character : text.toCharArray()) {
            if (opening.indexOf(character) >= 0) {
                stack.push(character);
            } else {
                int index = closing.indexOf(character);
                if (index < 0 || stack.isEmpty() || stack.pop() != opening.charAt(index)) {
                    return false;
                }
            }
        }
        return stack.isEmpty();
    }

    public static void main(String[] args) {
        List<String> lines = new ArrayList<>();
        for (String text : new String[] {"([])", "([)]", "(", ""}) {
            lines.add(balanced(text) ? "1" : "0");
        }
        System.out.println(String.join("\n", lines));
    }
}
