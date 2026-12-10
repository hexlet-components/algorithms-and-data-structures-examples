package main

import (
	"fmt"
	"iter"
	"slices"
)

func sum(items iter.Seq[any]) int {
	result := 0

	for item := range items {
		result += item.(int)
	}

	return result
}

func main() {
	fmt.Println(sum(slices.Values([]any{1, 2, 3, 4}))) // => 10
}
