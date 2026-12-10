package main

import "fmt"

func palindrome(word string) bool {
	letters := []rune(word)

	for i := 0; i < len(letters)/2; i++ {
		if letters[i] != letters[len(letters)-1-i] {
			return false
		}
	}

	return true
}

func main() {
	fmt.Println(palindrome(""))     // true
	fmt.Println(palindrome("a"))    // true
	fmt.Println(palindrome("ab"))   // false
	fmt.Println(palindrome("aha"))  // true
	fmt.Println(palindrome("abba")) // true
}
