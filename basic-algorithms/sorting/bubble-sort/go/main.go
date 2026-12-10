package main

import (
	"fmt"
	"strings"
)

func bubbleSort(items []int) {
	for limit := len(items) - 1; limit > 0; limit-- {
		for i := 0; i < limit; i++ {
			if items[i] > items[i+1] {
				temporary := items[i]
				items[i] = items[i+1]
				items[i+1] = temporary
			}
		}
	}
}

func main() {
	items := []int{2, 3, 4, 3, 1, 2, 4, 5, 1, 2}
	bubbleSort(items)
	fmt.Println(strings.ReplaceAll(fmt.Sprint(items), " ", ", ")) // => [1 1 2 2 2 3 3 4 4 5]
}
