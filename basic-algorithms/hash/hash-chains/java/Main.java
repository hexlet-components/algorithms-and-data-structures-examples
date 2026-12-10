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
