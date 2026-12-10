public class Main {
    public static void main(String[] args) {
        String[] capitals = new String[100];

        capitals[881 % 100] = "Вена";
        capitals[1237 % 100] = "Берлин";
        capitals[1323 % 100] = "Вильнюс";
        capitals[1614 % 100] = "Тирана";
        capitals[1167 % 100] = "Копенгаген";
        capitals[963 % 100] = "Люксембург";
        capitals[1067 % 100] = "Минск";
        capitals[1191 % 100] = "Дублин";
        capitals[1275 % 100] = "Амстердам";
        capitals[752 % 100] = "Ватикан";
        capitals[1786 % 100] = "Рейкьявик";
        capitals[1200 % 100] = "Варшава";
        capitals[1872 % 100] = "Будапешт";
        capitals[856 % 100] = "Мадрид";
        capitals[1147 % 100] = "Москва";
        System.out.println(App.getCity(capitals, 1167)); // => Минск
    }
}

class App {
    public static String getCity(String[] capitals, int year) {
        return capitals[year % 100];
    }
}
