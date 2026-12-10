package main

import (
	"fmt"
	"strings"
)

func traceSearch(items []string, target string, trace *[]string) int {
	first, last := 0, len(items)-1
	for first <= last {
		middle := first + (last-first)/2
		*trace = append(*trace, fmt.Sprintf("%d %d %d %s", first, last, middle, items[middle]))
		if items[middle] == target {
			return middle
		}
		if items[middle] < target {
			first = middle + 1
		} else {
			last = middle - 1
		}
	}
	return -1
}

func main() {
	lines := []string{}
	items := []string{"ant", "bee", "cat", "dog", "fox"}
	result := traceSearch(items, "dog", &lines)
	lines = append(lines, fmt.Sprint(result))
	result = traceSearch(items, "cow", &lines)
	lines = append(lines, fmt.Sprint(result))
	result = traceSearch([]string{}, "dog", &lines)
	lines = append(lines, fmt.Sprint(result))
	fmt.Println(strings.Join(lines, "\n"))
}
