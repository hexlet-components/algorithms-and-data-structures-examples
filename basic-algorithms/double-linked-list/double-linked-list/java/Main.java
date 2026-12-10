import java.util.Iterator;
import java.util.NoSuchElementException;

public class Main {
    public static int sum(Iterable<Object> items) {
        int result = 0;
        for (Object item : items) {
            result += (int) item;
        }
        return result;
    }

    public static void main(String[] args) {
        var list = new DoublyLinkedList();
        list.insertBegin(1);
        list.insertBegin(2);
        list.insertBegin(3);
        list.insertBegin(4);

        System.out.println(sum(list)); // => 10

        list.insertEnd(5);
        System.out.println("tail " + list.tail.value);
        System.out.println("sum " + sum(list));
        System.out.println("removeBegin " + list.removeBegin());
        System.out.println("removeBegin " + list.removeBegin());
        System.out.println("sum " + sum(list));
        System.out.println("removeBegin " + list.removeBegin());
        System.out.println("removeBegin " + list.removeBegin());
        System.out.println("removeBegin " + list.removeBegin());
        System.out.println("empty " + (list.head == null && list.tail == null ? "yes" : "no"));
    }
}

class DoublyLinkedListNode {

    Object value;
    DoublyLinkedListNode previous;
    DoublyLinkedListNode next;

    DoublyLinkedListNode(Object value, DoublyLinkedListNode previous, DoublyLinkedListNode next) {
        this.value = value;
        this.previous = previous;
        this.next = next;
    }
}

class DoublyLinkedList implements Iterable<Object> {

    DoublyLinkedListNode head = null;
    DoublyLinkedListNode tail = null;

    public void insertBegin(Object value) {
        if (head == null) {
            var node = new DoublyLinkedListNode(value, null, null);
            head = node;
            tail = node;
        } else {
            var node = new DoublyLinkedListNode(value, null, head);
            head.previous = node;
            head = node;
        }
    }

    public void insertEnd(Object value) {
        if (tail == null) {
            var node = new DoublyLinkedListNode(value, null, null);
            tail = node;
            head = node;
        } else {
            var node = new DoublyLinkedListNode(value, tail, null);
            tail.next = node;
            tail = node;
        }
    }

    public Object removeBegin() {
        if (head == null) {
            return null;
        }

        var result = head.value;

        if (head == tail) {
            head = null;
            tail = null;
        } else {
            head = head.next;
            head.previous = null;
        }

        return result;
    }

    @Override
    public Iterator<Object> iterator() {
        return new DoublyLinkedListIterator();
    }

    private class DoublyLinkedListIterator implements Iterator<Object> {
        DoublyLinkedListNode current = head;

        @Override
        public Object next() {
            if (!hasNext()) {
                throw new NoSuchElementException();
            }
            Object value = current.value;
            current = current.next;
            return value;
        }

        @Override
        public boolean hasNext() {
            return current != null;
        }
    }
}
