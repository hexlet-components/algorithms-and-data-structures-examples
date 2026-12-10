package main

import "fmt"

func binarySearch(items []int, value int) int {
	left := 0
	right := len(items) - 1

	for left <= right {
		middle := (left + right) / 2

		if value == items[middle] {
			return middle
		}

		if value < items[middle] {
			right = middle - 1
		} else {
			left = middle + 1
		}
	}

	return -1
}

func main() {
	items := []int{-3, -1, 1, 3, 5, 7, 9, 11}

	fmt.Println(binarySearch(items, 100)) // => -1
	fmt.Println(binarySearch(items, -1))  // => 1
	fmt.Println(binarySearch(items, 7))   // => 5
}
