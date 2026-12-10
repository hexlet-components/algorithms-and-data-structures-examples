package main

import (
	"fmt"
	"reflect"
)

type LinkedListNode struct {
	Value any
	Next  *LinkedListNode
}

type LinkedList struct {
	Head *LinkedListNode
}

func (list *LinkedList) Add(value any) {
	list.Head = &LinkedListNode{Value: value, Next: list.Head}
}

func (list *LinkedList) Insert(index int, value any) {
	if list.Head == nil {
		list.Head = &LinkedListNode{Value: value, Next: nil}
	} else if index == 0 {
		list.Add(value)
	} else {
		current := list.Head

		for current.Next != nil && index > 1 {
			current = current.Next
			index--
		}

		current.Next = &LinkedListNode{Value: value, Next: current.Next}
	}
}

func (list *LinkedList) Contains(value any) bool {
	current := list.Head

	for current != nil {
		// значением узла бывает срез, а срез оператором == не сравнивается
		if reflect.DeepEqual(current.Value, value) {
			return true
		}

		current = current.Next
	}

	return false
}

func (list *LinkedList) Length() int {
	result := 0
	current := list.Head

	for current != nil {
		result++
		current = current.Next
	}

	return result
}

func (list *LinkedList) Remove() any {
	if list.Head == nil {
		return nil
	}

	value := list.Head.Value
	list.Head = list.Head.Next

	return value
}

func (list *LinkedList) RemoveAt(index int) any {
	if list.Head == nil {
		return nil
	} else if index == 0 || list.Head.Next == nil {
		return list.Remove()
	} else {
		current := list.Head

		for current.Next.Next != nil && index > 1 {
			current = current.Next
			index--
		}

		value := current.Next.Value
		current.Next = current.Next.Next

		return value
	}
}

func main() {
	list := &LinkedList{}
	list.Add(3)
	list.Add(12)
	list.Add(8)
	list.Add(5)
	fmt.Println("length", list.Length())
	fmt.Println("contains 12", list.Contains(12))
	fmt.Println("contains 7", list.Contains(7))
	list.Insert(2, 10)
	list.Insert(0, 1)
	list.Insert(9, 7)
	fmt.Println("length", list.Length())
	fmt.Println("removeAt 2", list.RemoveAt(2))
	fmt.Println("removeAt 9", list.RemoveAt(9))
	fmt.Println("remove", list.Remove())
	fmt.Println("remove", list.Remove())
	fmt.Println("length", list.Length())
}
