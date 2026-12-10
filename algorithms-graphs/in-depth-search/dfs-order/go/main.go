package main

import (
	"fmt"
	"strings"
)

func dfsOrder(graph [][]int, start int) []int {
	stack := []int{start}
	seen := make([]bool, len(graph))
	order := []int{}
	for len(stack) > 0 {
		vertex := stack[len(stack)-1]
		stack = stack[:len(stack)-1]
		if seen[vertex] {
			continue
		}
		seen[vertex] = true
		order = append(order, vertex)
		for i := len(graph[vertex]) - 1; i >= 0; i-- {
			stack = append(stack, graph[vertex][i])
		}
	}
	return order
}

func main() {
	graph := [][]int{{1, 2}, {2}, {0}, {}}
	rows := [][]int{dfsOrder(graph, 0), dfsOrder(graph, 3)}
	lines := []string{}
	for _, row := range rows {
		values := make([]string, len(row))
		for i, value := range row {
			values[i] = fmt.Sprint(value)
		}
		lines = append(lines, strings.Join(values, ","))
	}
	output := strings.Join(lines, "\n")
	fmt.Println(output)
	if output != "0,1,2\n3" {
		panic("Unexpected result")
	}
}
