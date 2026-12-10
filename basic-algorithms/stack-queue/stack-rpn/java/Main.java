import java.util.ArrayList;
import java.util.List;

public class Main {
    public static void main(String[] args) {
        var stack = new Stack<Float>();
        var expression = "3 2 + 4 5 + *";
        String[] lexems = expression.split(" ");
        for (String lexem : lexems) {
            float a;
            float b;
            switch (lexem) {
                case "+":
                    b = stack.pop();
                    a = stack.pop();
                    stack.push(a + b);
                    break;
                case "-":
                    b = stack.pop();
                    a = stack.pop();
                    stack.push(a - b);
                    break;
                case "*":
                    b = stack.pop();
                    a = stack.pop();
                    stack.push(a * b);
                    break;
                case "/":
                    b = stack.pop();
                    a = stack.pop();
                    stack.push(a / b);
                    break;
                default:
                    stack.push(Float.parseFloat(lexem));
            }
        }

        System.out.println(stack.pop().intValue()); // 45
    }
}

class Stack<T> {
    List<T> items = new ArrayList<>();

    public void push(T item) {
        items.add(item);
    }

    public T pop() {
        var lastElementIndex = items.size() - 1;
        var lastElement = (T) items.get(lastElementIndex);
        items.remove(lastElementIndex);
        return lastElement;
    }

    public boolean isEmpty() {
        return items.isEmpty();
    }
}
