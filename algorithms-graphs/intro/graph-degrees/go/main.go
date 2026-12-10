package main

import (
	"fmt"
	"strings"
)

func main() {
	graph := [][]int{{1, 2}, {3}, {3}, {}}
	edges := 0
	degrees := make([]int, len(graph))
	for i, neighbours := range graph {
		degrees[i] = len(neighbours)
		edges += len(neighbours)
	}
	rows := [][]int{{len(graph), edges}, degrees}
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
	if output != "4,4\n2,1,1,0" {
		panic("Unexpected result")
	}
}
