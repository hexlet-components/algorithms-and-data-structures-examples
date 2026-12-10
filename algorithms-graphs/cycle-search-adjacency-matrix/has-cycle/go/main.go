package main

import (
	"fmt"
	"strings"
)

func hasCycle(graph [][]int) bool {
	state := make([]int, len(graph))
	var visit func(int) bool
	visit = func(vertex int) bool {
		if state[vertex] == 1 {
			return true
		}
		if state[vertex] == 2 {
			return false
		}
		state[vertex] = 1
		for _, next := range graph[vertex] {
			if visit(next) {
				return true
			}
		}
		state[vertex] = 2
		return false
	}
	for vertex := range graph {
		if state[vertex] == 0 && visit(vertex) {
			return true
		}
	}
	return false
}

func main() {
	a, b := 0, 0
	if hasCycle([][]int{{1, 2}, {3}, {3}, {}}) {
		a = 1
	}
	if hasCycle([][]int{{1, 2}, {3}, {3}, {0}}) {
		b = 1
	}
	rows := [][]int{{a}, {b}}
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
	if output != "0\n1" {
		panic("Unexpected result")
	}
}
