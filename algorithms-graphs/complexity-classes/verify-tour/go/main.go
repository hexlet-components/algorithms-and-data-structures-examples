package main

import (
	"fmt"
	"strings"
)

func verifyTour(matrix [][]int, tour []int, limit int) bool {
	n := len(matrix)
	if len(tour) != n+1 || tour[0] != tour[n] {
		return false
	}
	seen := make([]bool, n)
	total := 0
	for i := 0; i < n; i++ {
		from, to := tour[i], tour[i+1]
		if from < 0 || from >= n || to < 0 || to >= n || seen[from] {
			return false
		}
		seen[from] = true
		if matrix[from][to] < 0 {
			return false
		}
		total += matrix[from][to]
	}
	return total <= limit
}

func main() {
	matrix := [][]int{{0, 10, 15, 20}, {10, 0, 35, 25}, {15, 35, 0, 30}, {20, 25, 30, 0}}
	a, b, c := 0, 0, 0
	if verifyTour(matrix, []int{0, 1, 3, 2, 0}, 80) {
		a = 1
	}
	if verifyTour(matrix, []int{0, 1, 3, 2, 0}, 79) {
		b = 1
	}
	if verifyTour(matrix, []int{0, 1, 0, 2, 0}, 80) {
		c = 1
	}
	rows := [][]int{{a}, {b}, {c}}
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
	if output != "1\n0\n0" {
		panic("Unexpected result")
	}
}
