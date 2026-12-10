public class Main {
    public static void main(String[] args) {
        var table = new Hash();
        for (var i = 0; i < 150; i++) {
            table.set("key" + i, i);
        }
        table.set("key7", 700);
        System.out.println(table.get("key7")); // 700
        System.out.println(table.get("key42")); // 42
        System.out.println(table.get("key149")); // 149
        var missing = table.get("missing");
        System.out.println(missing == null ? "none" : missing); // none
    }
}

public class Hash {

    public LinkedList[] table = new LinkedList[0];
    public int count = 0;

    private int hash(String s) {
        var k = 65537L;
        var m = (int) Math.pow(2, 20);

        var result = 0L;
        var power = 1L;

        for (var i = 0; i < s.length(); i++) {
            result = (result + power * s.charAt(i)) % m;
            power = (power * k) % m;
        }

        return (int) result;
    }

    public int calculateIndex(LinkedList[] table, String key) {
        return hash(key) % table.length;
    }

    private void rebuildTableIfNeed() {
        if (table.length == 0) {
            table = new LinkedList[128];
            return;
        }
        var loadFactor = (double) count / table.length;
        if (loadFactor >= 0.8) {
            LinkedList[] newTable = new LinkedList[table.length * 2];
            for (LinkedList list : table) {
                if (list == null) {
                    continue;
                }
                for (var node = list.head; node != null; node = node.next) {
                    Object[] casted = (Object[]) node.value;
                    var newIndex = calculateIndex(newTable, (String) casted[0]);
                    if (newTable[newIndex] == null) {
                        newTable[newIndex] = new LinkedList();
                    }

                    newTable[newIndex].append(casted);
                }
            }

            table = newTable;
        }
    }

    public void set(String key, Object value) {
        this.rebuildTableIfNeed();
        var index = calculateIndex(table, key);

        if (table[index] == null) {
            table[index] = new LinkedList();
        }

        for (var node = table[index].head; node != null; node = node.next) {
            var pair = (Object[]) node.value;
            if (pair[0].equals(key)) {
                pair[1] = value;
                return;
            }
        }

        table[index].append(new Object[] {key, value});
        count++;
    }

    public Object get(String key) {
        if (table.length == 0) {
            return null;
        }
        var index = calculateIndex(table, key);
        if (table[index] == null) {
            return null;
        }

        for (var node = table[index].head; node != null; node = node.next) {
            var casted = (Object[]) node.value;
            if (casted[0].equals(key)) {
                return casted[1];
            }
        }

        return null;
    }
}

class LinkedListNode {

    public Object value;
    public LinkedListNode next;

    LinkedListNode(Object value, LinkedListNode next) {
        this.value = value;
        this.next = next;
    }
}

class LinkedList {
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
