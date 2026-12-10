import java.util.*;

public class Main {
    public static void main(String[] args) {
        List<Valuable> valuables =
                List.of(
                        new Valuable("Корона", 1.5, 150000),
                        new Valuable("Кувшинчик", 4, 60000),
                        new Valuable("Кувшин", 8, 80000),
                        new Valuable("Шкатулка", 2, 40000),
                        new Valuable("Сундучок", 8, 90000),
                        new Valuable("Сундук", 12, 120000),
                        new Valuable("Диадема", 1.2, 70000),
                        new Valuable("Горшок с монетами", 3, 40000),
                        new Valuable("Сабля", 8, 90000),
                        new Valuable("Скипетр", 6, 30000));

        App.bruteforce(valuables, new ArrayList<>(), 20, 0.0, 0.0);
        System.out.println(String.join(",", App.names));
        System.out.println((int) App.resultPrice);
        System.out.println(App.resultWeight);
        // App.names = ["Сабля", "Горшок с монетами", "Диадема", "Шкатулка", "Кувшинчик", "Корона"]
        // App.resultPrice = 450000
        // App.resultWeight = 19.7
    }
}

record Valuable(String name, double weight, int price) {}

class App {
    static List<String> names = new ArrayList<>();
    static double resultPrice = 0.0;
    static double resultWeight = 0.0;

    static void bruteforce(
            List<Valuable> valuables,
            List<Valuable> seen,
            double maxWeight,
            double sumPrice,
            double sumWeight) {
        var isLeaf = true;

        for (var val : valuables) {
            if (seen.contains(val)) {
                continue;
            }

            if (val.weight() + sumWeight > maxWeight) {
                continue;
            }

            isLeaf = false;
            seen.add(val);
            bruteforce(
                    valuables, seen, maxWeight, sumPrice + val.price(), sumWeight + val.weight());
            seen.remove(seen.size() - 1);
        }

        if (isLeaf && sumPrice >= resultPrice) {
            resultPrice = sumPrice;
            resultWeight = sumWeight;
            names = seen.stream().map(Valuable::name).toList();
        }
    }
}
