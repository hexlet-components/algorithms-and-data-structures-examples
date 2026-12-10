package main

import (
	"fmt"
	"strings"
)

func removeDuplicates(items []int) []int {
	visited := map[int]bool{}

	for i := 0; i < len(items); i++ {
		if visited[items[i]] {
			items = append(items[:i], items[i+1:]...)
			i--
		} else {
			visited[items[i]] = true
		}
	}

	return items
}

func main() {
	items := []int{3, 1, 3, 2, 1, 3, 4, 2}
	items = removeDuplicates(items)
	fmt.Println(strings.Trim(fmt.Sprint(items), "[]"))
}
