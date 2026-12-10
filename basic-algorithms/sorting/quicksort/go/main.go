package main

import (
	"fmt"
	"strings"
)

func partition(items []int, left, right, pivot int) int {
	for {
		for items[left] < pivot {
			left++
		}

		for items[right] > pivot {
			right--
		}

		if left >= right {
			return right + 1
		}

		temporary := items[left]
		items[left] = items[right]
		items[right] = temporary

		left++
		right--
	}
}

func sort(items []int, left, right int) {
	length := right - left + 1

	if length < 2 {
		return
	}

	pivot := items[left]

	splitIndex := partition(items, left, right, pivot)
	sort(items, left, splitIndex-1)
	sort(items, splitIndex, right)
}

func quicksort(items []int) {
	sort(items, 0, len(items)-1)
}

func main() {
	items := []int{57, 10, 52, 43, 55, 93, 34, 24, 99}
	quicksort(items)
	fmt.Println(strings.ReplaceAll(fmt.Sprint(items), " ", ", ")) // => [10 24 34 43 52 55 57 93 99]
}
