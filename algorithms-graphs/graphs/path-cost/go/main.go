package main

import (
	"fmt"
	"strings"
)

func pathCost(matrix [][]int, path []int) int {
	total := 0
	for i := 1; i < len(path); i++ {
		weight := matrix[path[i-1]][path[i]]
		if weight < 0 {
			return -1
		}
		total += weight
	}
	return total
}

func main() {
	matrix := [][]int{{0, 4, -1}, {-1, 0, 3}, {-1, -1, 0}}
	rows := [][]int{{pathCost(matrix, []int{0, 1, 2})}, {pathCost(matrix, []int{2, 1, 0})}}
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
	if output != "7\n-1" {
		panic("Unexpected result")
	}
}
