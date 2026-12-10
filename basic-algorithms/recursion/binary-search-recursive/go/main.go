package main

import "fmt"

func binarySearch(items []int, value, left, right int) int {
	if left > right {
		return -1
	}

	middle := (left + right) / 2

	if value == items[middle] {
		return middle
	}

	if value < items[middle] {
		return binarySearch(items, value, left, middle-1)
	}

	return binarySearch(items, value, middle+1, right)
}

func main() {
	items := []int{-3, -1, 1, 3, 5, 7, 9, 11}

	fmt.Println(binarySearch(items, 100, 0, len(items)-1)) // => -1
	fmt.Println(binarySearch(items, -1, 0, len(items)-1))  // => 1
	fmt.Println(binarySearch(items, 7, 0, len(items)-1))   // => 5
}
