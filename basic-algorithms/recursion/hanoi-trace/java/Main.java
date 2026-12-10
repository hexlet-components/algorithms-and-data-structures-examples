import java.util.*;

public class Main {
    static void hanoiTrace(int height, int start, int to, List<String> trace) {
        trace.add("enter " + height + " " + start + " " + to);
        if (height == 1) {
            trace.add("move " + start + " " + to);
        } else {
            int temporary = 6 - start - to;
            hanoiTrace(height - 1, start, temporary, trace);
            trace.add("move " + start + " " + to);
            hanoiTrace(height - 1, temporary, to, trace);
        }
        trace.add("leave " + height + " " + start + " " + to);
    }

    public static void main(String[] args) {
        List<String> lines = new ArrayList<>();
        hanoiTrace(2, 1, 2, lines);
        System.out.println(String.join("\n", lines));
    }
}
