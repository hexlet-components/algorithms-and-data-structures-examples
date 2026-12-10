public class Main {
    static int maximum(int[] values) {
        int best = values[0];
        for (int value : values) {
            if (value > best) {
                best = value;
            }
        }
        return best;
    }

    public static void main(String[] args) {
        System.out.println(maximum(new int[] {47, 19, 82, 35}));
    }
}
