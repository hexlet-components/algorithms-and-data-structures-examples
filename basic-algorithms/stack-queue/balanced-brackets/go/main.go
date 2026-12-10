package main

import (
	"fmt"
	"strings"
)

func balanced(text string) bool {
	stack := []rune{}
	opening, closing := "([{", ")]}"
	for _, character := range text {
		if strings.ContainsRune(opening, character) {
			stack = append(stack, character)
		} else {
			index := strings.IndexRune(closing, character)
			if index < 0 || len(stack) == 0 || stack[len(stack)-1] != rune(opening[index]) {
				return false
			}
			stack = stack[:len(stack)-1]
		}
	}
	return len(stack) == 0
}

func main() {
	lines := []string{}
	for _, text := range []string{"([])", "([)]", "(", ""} {
		if balanced(text) {
			lines = append(lines, "1")
		} else {
			lines = append(lines, "0")
		}
	}
	fmt.Println(strings.Join(lines, "\n"))
}
