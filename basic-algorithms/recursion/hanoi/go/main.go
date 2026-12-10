package main

import "fmt"

func hanoi(height, from, to int) {
	if height == 1 {
		fmt.Printf("с %d на %d\n", from, to)
		return
	}

	temporary := 6 - from - to
	hanoi(height-1, from, temporary)
	fmt.Printf("с %d на %d\n", from, to)
	hanoi(height-1, temporary, to)
}

func main() {
	hanoi(4, 1, 2)
	// => с 1 на 3
	// => с 1 на 2
	// => с 3 на 2
	// => с 1 на 3
	// => с 2 на 1
	// => с 2 на 3
	// => с 1 на 3
	// => с 1 на 2
	// => с 3 на 2
	// => с 3 на 1
	// => с 2 на 1
	// => с 3 на 2
	// => с 1 на 3
	// => с 1 на 2
	// => с 3 на 2
}
