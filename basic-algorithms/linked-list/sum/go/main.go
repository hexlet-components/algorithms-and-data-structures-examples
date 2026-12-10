package main

import "fmt"

func sum(items []int) int {
	result := 0

	for i := 0; i < len(items); i++ {
		result += items[i]
	}

	return result
}

func main() {
	fmt.Println(sum([]int{1, 2, 3, 4})) // 10
}
