package main

import "fmt"

func average(items []int) float64 {
	sum := 0

	for i := 0; i < len(items); i++ {
		sum += items[i]
	}

	return float64(sum) / float64(len(items))
}

func main() {
	items := []int{86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28}
	fmt.Println(average(items)) // 54.3
}
