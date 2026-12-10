package main

import (
	"fmt"
	"strings"
)

type DemoNode struct {
	Value          int
	Previous, Next *DemoNode
}
type DemoList struct{ Head, Tail *DemoNode }

func (list *DemoList) removeFirst() int {
	if list.Head == nil {
		return -1
	}
	removed := list.Head
	list.Head = removed.Next
	if list.Head == nil {
		list.Tail = nil
	} else {
		list.Head.Previous = nil
	}
	removed.Next = nil
	return removed.Value
}

func main() {
	lines := []string{}
	list := &DemoList{}
	list.Head = &DemoNode{Value: 10}
	list.Tail = &DemoNode{Value: 20, Previous: list.Head}
	list.Head.Next = list.Tail
	lines = append(lines, fmt.Sprint(list.removeFirst()))
	lines = append(lines, fmt.Sprintf("%d %d", list.Head.Value, list.Tail.Value))
	if list.Head.Previous != nil {
		panic("previous")
	}
	lines = append(lines, fmt.Sprint(list.removeFirst()), fmt.Sprint(list.removeFirst()))
	if list.Head == nil && list.Tail == nil {
		lines = append(lines, "empty")
	} else {
		lines = append(lines, "broken")
	}
	fmt.Println(strings.Join(lines, "\n"))
}
