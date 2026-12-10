public class Main {
    public static void main(String[] args) {
        System.out.println(App.palindrome("")); // true
        System.out.println(App.palindrome("a")); // true
        System.out.println(App.palindrome("ab")); // false
        System.out.println(App.palindrome("aha")); // true
        System.out.println(App.palindrome("abba")); // true
    }
}

class App {
    public static boolean palindrome(String word) {
        for (var i = 0; i < word.length() / 2; i++) {
            if (word.charAt(i) != word.charAt(word.length() - 1 - i)) {
                return false;
            }
        }

        return true;
    }
}
