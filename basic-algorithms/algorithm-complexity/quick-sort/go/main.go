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

		items[left], items[right] = items[right], items[left]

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

func quickSort(items []int) {
	sort(items, 0, len(items)-1)
}

func main() {
	items := []int{86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28}

	quickSort(items)
	fmt.Println(strings.Trim(fmt.Sprint(items), "[]"))
}
