package main

import (
	"fmt"
	"reflect"
)

type Stack struct {
	items LinkedList
}

func (stack *Stack) Push(value any) {
	stack.items.Add(value)
}

func (stack *Stack) Pop() any {
	return stack.items.Remove()
}

func (stack *Stack) IsEmpty() bool {
	return stack.items.Head == nil
}

func state(stack *Stack) string {
	if stack.IsEmpty() {
		return "empty"
	}

	return "not empty"
}

func main() {
	stack := Stack{}
	stack.Push(1)
	stack.Push(2)
	stack.Push(3)
	fmt.Println(stack.Pop())   // 3
	fmt.Println(stack.Pop())   // 2
	fmt.Println(state(&stack)) // not empty
	fmt.Println(stack.Pop())   // 1
	fmt.Println(state(&stack)) // empty
}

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

func (list *LinkedList) Append(value any) {
	list.Insert(list.Length(), value)
}
