package main

import "fmt"

func maximum(values []int) int {
	best := values[0]
	for _, value := range values {
		if value > best {
			best = value
		}
	}
	return best
}

func main() {
	fmt.Println(maximum([]int{47, 19, 82, 35}))
}
