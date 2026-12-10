package main

import (
	"fmt"
	"strings"
)

func bubbleCount(items []int) int {
	comparisons := 0
	for end := len(items) - 1; end > 0; end-- {
		swapped := false
		for i := 0; i < end; i++ {
			comparisons++
			if items[i] > items[i+1] {
				items[i], items[i+1] = items[i+1], items[i]
				swapped = true
			}
		}
		if !swapped {
			break
		}
	}
	return comparisons
}

func main() {
	lines := []string{}
	for _, items := range [][]int{{1, 2, 3, 4}, {4, 3, 2, 1}, {2, 1, 2, 1}} {
		lines = append(lines, fmt.Sprint(bubbleCount(items)))
	}
	fmt.Println(strings.Join(lines, "\n"))
}
