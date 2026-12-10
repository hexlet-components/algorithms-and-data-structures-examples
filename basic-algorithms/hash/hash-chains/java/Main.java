public class Main {
    public static void main(String[] args) {
        var app = new App();
        app.setCapital(881, "Вена");
        app.setCapital(1237, "Берлин");
        app.setCapital(1323, "Вильнюс");
        app.setCapital(1614, "Тирана");
        app.setCapital(1167, "Копенгаген");
        app.setCapital(963, "Люксембург");
        app.setCapital(1067, "Минск");
        app.setCapital(1191, "Дублин");
        app.setCapital(1275, "Амстердам");
        app.setCapital(752, "Ватикан");
        app.setCapital(1786, "Рейкьявик");
        app.setCapital(1200, "Варшава");
        app.setCapital(1872, "Будапешт");
        app.setCapital(856, "Мадрид");
        app.setCapital(1147, "Москва");
        System.out.println(app.getCapital(1167)); // Копенгаген
        System.out.println(app.getCapital(1067)); // Минск
        System.out.println(app.getCapital(1191)); // Дублин
        var missing = app.getCapital(1999);
        System.out.println(missing == null ? "none" : missing); // none
    }
}

class App {
    private LinkedList[] capitals = new LinkedList[100];

    public void setCapital(int year, String city) {
        var index = year % capitals.length;
        if (capitals[index] == null) {
            capitals[index] = new LinkedList();
        }

        capitals[index].append(new Object[] {year, city});
    }

    public String getCapital(int year) {
        var index = year % capitals.length;

        if (capitals[index] == null) {
            return null;
        }

        for (var node = capitals[index].head; node != null; node = node.next) {
            var casted = (Object[]) node.value;
            if ((int) casted[0] == year) {
                return (String) casted[1];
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
