package main

import (
	"fmt"
	"strings"
)

func greedyValue(weights, values []int, capacity int) int {
	total := 0
	for i, weight := range weights {
		if weight <= capacity {
			capacity -= weight
			total += values[i]
		}
	}
	return total
}

func main() {
	rows := [][]int{{greedyValue([]int{10, 20, 30}, []int{60, 100, 120}, 50)}, {100 + 120}}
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
	if output != "160\n220" {
		panic("Unexpected result")
	}
}
