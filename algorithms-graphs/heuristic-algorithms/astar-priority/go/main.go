package main

import (
	"fmt"
	"strings"
)

func priority(row, column, elapsed, goalRow, goalColumn int) int {
	dr, dc := row-goalRow, column-goalColumn
	if dr < 0 {
		dr = -dr
	}
	if dc < 0 {
		dc = -dc
	}
	return elapsed + dr + dc
}

func main() {
	rows := [][]int{{priority(0, 1, 2, 2, 2)}, {priority(1, 2, 3, 2, 2)}}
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
	if output != "5\n4" {
		panic("Unexpected result")
	}
}
