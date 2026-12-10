public class LinkedList {
    public LinkedListNode head = null;

    public void add(Object value) {
        head = new LinkedListNode(value, head);
    }

    public void insert(int index, Object value) {
        if (head == null) {
            head = new LinkedListNode(value, null);
        } else if (index == 0) {
            add(value);
        } else {
            var current = head;
            while (current.next != null && index > 1) {
                current = current.next;
                index = index - 1;
            }

            current.next = new LinkedListNode(value, current.next);
        }
    }

    public boolean contains(Object value) {
        var current = head;
        while (current != null) {
            if (current.value.equals(value)) {
                return true;
            }

            current = current.next;
        }

        return false;
    }

    public int length() {
        var result = 0;
        var current = this.head;

        while (current != null) {
            result = result + 1;
            current = current.next;
        }

        return result;
    }

    public Object remove() {
        if (head == null) {
            return null;
        }

        var value = head.value;
        head = head.next;

        return value;
    }

    public Object removeAt(int index) {
        if (head == null) {
            return null;
        } else if (index == 0 || head.next == null) {
            return remove();
        } else {
            var current = this.head;
            while (current.next.next != null && index > 1) {
                current = current.next;
                index = index - 1;
            }

            var value = current.next.value;
            current.next = current.next.next;

            return value;
        }
    }

    public void append(Object value) {
        insert(length(), value);
    }
}
