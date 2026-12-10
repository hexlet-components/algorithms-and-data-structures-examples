package main

import (
	"fmt"
	"strings"
)

func selectionSort(items []int) {
	for i := 0; i < len(items)-1; i++ {
		indexMin := i

		for j := i + 1; j < len(items); j++ {
			if items[j] < items[indexMin] {
				indexMin = j
			}
		}

		temporary := items[i]
		items[i] = items[indexMin]
		items[indexMin] = temporary
	}
}

func main() {
	items := []int{2, 3, 4, 3, 1, 2, 4, 5, 1, 2}
	selectionSort(items)
	fmt.Println(strings.ReplaceAll(fmt.Sprint(items), " ", ", "))
}
