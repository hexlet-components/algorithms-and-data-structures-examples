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

		items[i], items[indexMin] = items[indexMin], items[i]
	}
}

func main() {
	items := []int{86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28}

	selectionSort(items)
	fmt.Println(strings.Trim(fmt.Sprint(items), "[]"))
}
