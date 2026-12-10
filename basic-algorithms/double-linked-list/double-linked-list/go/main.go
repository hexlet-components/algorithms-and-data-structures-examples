package main

import (
	"fmt"
	"iter"
)

type DoublyLinkedListNode struct {
	Value    any
	Previous *DoublyLinkedListNode
	Next     *DoublyLinkedListNode
}

type DoublyLinkedList struct {
	Head *DoublyLinkedListNode
	Tail *DoublyLinkedListNode
}

func (list *DoublyLinkedList) InsertBegin(value any) {
	if list.Head == nil {
		node := &DoublyLinkedListNode{Value: value}
		list.Head = node
		list.Tail = node
	} else {
		node := &DoublyLinkedListNode{Value: value, Next: list.Head}
		list.Head.Previous = node
		list.Head = node
	}
}

func (list *DoublyLinkedList) InsertEnd(value any) {
	if list.Tail == nil {
		node := &DoublyLinkedListNode{Value: value}
		list.Tail = node
		list.Head = node
	} else {
		node := &DoublyLinkedListNode{Value: value, Previous: list.Tail}
		list.Tail.Next = node
		list.Tail = node
	}
}

func (list *DoublyLinkedList) RemoveBegin() any {
	if list.Head == nil {
		return nil
	}

	result := list.Head.Value

	if list.Head == list.Tail {
		list.Head = nil
		list.Tail = nil
	} else {
		list.Head = list.Head.Next
		list.Head.Previous = nil
	}

	return result
}

func (list *DoublyLinkedList) Fore() iter.Seq[any] {
	return func(yield func(any) bool) {
		for current := list.Head; current != nil; current = current.Next {
			if !yield(current.Value) {
				return
			}
		}
	}
}

func sum(items iter.Seq[any]) int {
	result := 0

	for item := range items {
		result += item.(int)
	}

	return result
}

func main() {
	list := &DoublyLinkedList{}
	list.InsertBegin(1)
	list.InsertBegin(2)
	list.InsertBegin(3)
	list.InsertBegin(4)

	fmt.Println(sum(list.Fore())) // => 10

	list.InsertEnd(5)
	fmt.Println("tail", list.Tail.Value)
	fmt.Println("sum", sum(list.Fore()))
	fmt.Println("removeBegin", list.RemoveBegin())
	fmt.Println("removeBegin", list.RemoveBegin())
	fmt.Println("sum", sum(list.Fore()))
	fmt.Println("removeBegin", list.RemoveBegin())
	fmt.Println("removeBegin", list.RemoveBegin())
	fmt.Println("removeBegin", list.RemoveBegin())
	if list.Head == nil && list.Tail == nil {
		fmt.Println("empty yes")
	} else {
		fmt.Println("empty no")
	}
}
