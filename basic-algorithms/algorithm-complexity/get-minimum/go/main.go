package main

import "fmt"

func getMinimum(items []int) int {
	minimum := items[0]

	for i := 1; i < len(items); i++ {
		if minimum > items[i] {
			minimum = items[i]
		}
	}

	return minimum
}

func main() {
	items := []int{86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28}
	fmt.Println(getMinimum(items)) // 5
}
