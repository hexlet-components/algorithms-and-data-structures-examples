public class Main {
    public static void main(String[] args) {
        var stack = new Stack();
        stack.push(1);
        stack.push(2);
        stack.push(3);
        System.out.println((Object) stack.pop()); // 3
        System.out.println((Object) stack.pop()); // 2
        System.out.println(stack.isEmpty() ? "empty" : "not empty"); // not empty
        System.out.println((Object) stack.pop()); // 1
        System.out.println(stack.isEmpty() ? "empty" : "not empty"); // empty
    }
}

class Stack {
    LinkedList items = new LinkedList();

    public <T> void push(T value) {
        items.add(value);
    }

    public <T> T pop() {
        return (T) items.remove();
    }

    public boolean isEmpty() {
        return items.head == null;
    }
}
