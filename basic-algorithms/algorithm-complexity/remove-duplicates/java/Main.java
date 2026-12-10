import java.util.ArrayList;
import java.util.HashSet;
import java.util.List;
import java.util.Set;

public class Main {
    public static void main(String[] args) {
        List<Integer> items = new ArrayList<>(List.of(3, 1, 3, 2, 1, 3, 4, 2));
        App.removeDuplicates(items);
        System.out.println(String.join(" ", items.stream().map(String::valueOf).toList()));
    }
}

class App {
    public static void removeDuplicates(List<Integer> items) {
        Set<Integer> visited = new HashSet<>();

        for (var i = 0; i < items.size(); i++) {
            if (visited.contains(items.get(i))) {
                items.remove(i);
                i--;
            } else {
                visited.add(items.get(i));
            }
        }
    }
}
