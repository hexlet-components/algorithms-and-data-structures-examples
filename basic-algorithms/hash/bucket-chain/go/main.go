package main

import (
	"fmt"
	"strings"
)

type DemoEntry struct {
	Key   int
	Value string
	Next  *DemoEntry
}

func lookup(buckets []*DemoEntry, key int) string {
	current := buckets[key%len(buckets)]
	for current != nil {
		if current.Key == key {
			return current.Value
		}
		current = current.Next
	}
	return "none"
}

func main() {
	lines := []string{}
	buckets := make([]*DemoEntry, 4)
	buckets[1] = &DemoEntry{1, "one", &DemoEntry{5, "five", &DemoEntry{9, "nine", nil}}}
	for _, key := range []int{5, 13, 2} {
		lines = append(lines, lookup(buckets, key))
	}
	fmt.Println(strings.Join(lines, "\n"))
}
