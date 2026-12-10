package main

import (
	"fmt"
	"strconv"
	"strings"
)

type Stack[T any] struct {
	items []T
}

func (stack *Stack[T]) Push(value T) {
	stack.items = append(stack.items, value)
}

func (stack *Stack[T]) Pop() T {
	lastIndex := len(stack.items) - 1
	lastItem := stack.items[lastIndex]
	stack.items = stack.items[:lastIndex]

	return lastItem
}

func (stack *Stack[T]) IsEmpty() bool {
	return len(stack.items) == 0
}

func main() {
	stack := Stack[float64]{}
	expression := "3 2 + 4 5 + *"
	lexems := strings.Split(expression, " ")

	for _, lexem := range lexems {
		var a, b float64

		switch lexem {
		case "+":
			b = stack.Pop()
			a = stack.Pop()
			stack.Push(a + b)
		case "-":
			b = stack.Pop()
			a = stack.Pop()
			stack.Push(a - b)
		case "*":
			b = stack.Pop()
			a = stack.Pop()
			stack.Push(a * b)
		case "/":
			b = stack.Pop()
			a = stack.Pop()
			stack.Push(a / b)
		default:
			number, _ := strconv.ParseFloat(lexem, 64)
			stack.Push(number)
		}
	}

	fmt.Println(stack.Pop()) // 45
}
