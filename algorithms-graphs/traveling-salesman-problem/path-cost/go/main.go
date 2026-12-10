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
	matrix := [][]int{{0, 10, 15, 20}, {10, 0, 35, 25}, {15, 35, 0, 30}, {20, 25, 30, 0}}
	rows := [][]int{{pathCost(matrix, []int{0, 1, 2, 3, 0})}, {pathCost(matrix, []int{0, 1, 3, 2, 0})}, {pathCost(matrix, []int{0, 1, 3, 2})}}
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
	if output != "95\n80\n65" {
		panic("Unexpected result")
	}
}
