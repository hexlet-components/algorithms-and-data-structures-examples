package main

import (
	"fmt"
	"strings"
)

type DemoNode struct {
	Value int
	Next  *DemoNode
}

func removeAfter(previous *DemoNode) *DemoNode {
	removed := previous.Next
	if removed == nil {
		return nil
	}
	previous.Next = removed.Next
	removed.Next = nil
	return removed
}

func main() {
	lines := []string{}
	head := &DemoNode{10, &DemoNode{20, &DemoNode{30, nil}}}
	removed := removeAfter(head)
	lines = append(lines, fmt.Sprint(removed.Value), fmt.Sprintf("%d %d", head.Value, head.Next.Value))
	if removed.Next == nil {
		lines = append(lines, "detached")
	} else {
		lines = append(lines, "linked")
	}
	if removeAfter(head.Next) == nil {
		lines = append(lines, "none")
	} else {
		lines = append(lines, "removed")
	}
	fmt.Println(strings.Join(lines, "\n"))
}
