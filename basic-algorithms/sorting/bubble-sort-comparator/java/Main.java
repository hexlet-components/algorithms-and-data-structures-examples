import java.util.Arrays;
import java.util.Map;
import java.util.function.ToIntBiFunction;

public class Main {
    public static void main(String[] args) {
        Map[] products = {
            Map.of("name", "Телевизор", "price", 100000, "rating", 9.1),
            Map.of("name", "Холодильник", "price", 20000, "rating", 8.3),
            Map.of("name", "Пылесос", "price", 14000, "rating", 7.5),
            Map.of("name", "Стиральная машина", "price", 30000, "rating", 9.2),
            Map.of("name", "Миелофон", "price", 200000, "rating", 8.7),
            Map.of("name", "Микроволновка", "price", 7000, "rating", 8.2),
            Map.of("name", "Проигрыватель", "price", 20000, "rating", 9.0),
            Map.of("name", "Посудомоечная машина", "price", 80000, "rating", 7.8),
            Map.of("name", "Мультиварка", "price", 5000, "rating", 7.1)
        };

        App.bubbleSort(products, App.compareByPrice);
        System.out.println(App.names(products));

        App.bubbleSort(products, App.compareByRating);
        System.out.println(App.names(products));
    }
}

class App {
    public static ToIntBiFunction<Map<String, Object>, Map<String, Object>> compareByPrice =
            (item1, item2) -> {
                var price1 = (int) item1.get("price");
                var price2 = (int) item2.get("price");

                if (price1 < price2) {
                    return -1;
                } else if (price1 == price2) {
                    return 0;
                } else {
                    return 1;
                }
            };

    public static ToIntBiFunction<Map<String, Object>, Map<String, Object>> compareByRating =
            (item1, item2) -> {
                var rating1 = (double) item1.get("rating");
                var rating2 = (double) item2.get("rating");

                if (rating1 < rating2) {
                    return -1;
                } else if (rating1 == rating2) {
                    return 0;
                } else {
                    return 1;
                }
            };

    public static void bubbleSort(Map[] items, ToIntBiFunction comparator) {
        for (var limit = items.length - 1; limit > 0; limit--) {
            for (var i = 0; i < limit; i++) {
                if (comparator.applyAsInt(items[i], items[i + 1]) > 0) {
                    var temporary = items[i];
                    items[i] = items[i + 1];
                    items[i + 1] = temporary;
                }
            }
        }
    }

    public static String names(Map[] items) {
        return String.join(
                ", ", Arrays.stream(items).map(item -> (String) item.get("name")).toList());
    }
}
