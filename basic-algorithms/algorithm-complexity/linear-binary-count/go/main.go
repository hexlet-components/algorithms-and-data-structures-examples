package main

import (
	"fmt"
	"strings"
)

func linearCount(items []int, target int) int {
	checks := 0
	for _, value := range items {
		checks++
		if value == target {
			break
		}
	}
	return checks
}

func binaryCount(items []int, target int) int {
	first, last, checks := 0, len(items)-1, 0
	for first <= last {
		middle := first + (last-first)/2
		checks++
		if items[middle] == target {
			break
		}
		if items[middle] < target {
			first = middle + 1
		} else {
			last = middle - 1
		}
	}
	return checks
}

func main() {
	lines := []string{}
	for _, size := range []int{8, 16, 32} {
		items := make([]int, size)
		for i := range items {
			items[i] = i
		}
		lines = append(lines, fmt.Sprintf("%d %d %d", size, linearCount(items, size), binaryCount(items, size)))
	}
	fmt.Println(strings.Join(lines, "\n"))
}
