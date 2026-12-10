package main

import "fmt"

func sortedMinimum(sortedItems []int) int {
	return sortedItems[0]
}

func main() {
	items := []int{5, 20, 28, 32, 33, 39, 41, 44, 54, 55, 56, 58, 63, 64, 66, 76, 77, 86, 93, 96}
	fmt.Println(sortedMinimum(items)) // 5
}
