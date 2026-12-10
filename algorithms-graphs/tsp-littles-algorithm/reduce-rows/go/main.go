package main

import (
	"fmt"
	"strings"
)

func reduceRows(matrix [][]int) int {
	bound := 0
	for _, row := range matrix {
		minimum := -1
		for _, value := range row {
			if value >= 0 && (minimum < 0 || value < minimum) {
				minimum = value
			}
		}
		bound += minimum
		for i, value := range row {
			if value >= 0 {
				row[i] -= minimum
			}
		}
	}
	return bound
}

func main() {
	matrix := [][]int{{-1, 2, 7}, {3, -1, 4}, {5, 6, -1}}
	bound := reduceRows(matrix)
	rows := [][]int{{bound}, matrix[0]}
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
	if output != "10\n-1,0,5" {
		panic("Unexpected result")
	}
}
