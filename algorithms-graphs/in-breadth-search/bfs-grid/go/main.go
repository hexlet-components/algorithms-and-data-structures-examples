package main

import (
	"fmt"
	"slices"
	"strconv"
	"strings"
)

// параметр назван grid: имя map в go занято встроенным типом
func bfs(grid [][]int, fromRow, fromColumn, toRow, toColumn int) []string {
	pack := func(row, column int) string {
		return fmt.Sprintf("%d:%d", row, column)
	}

	unpack := func(cell string) (int, int) {
		parts := strings.Split(cell, ":")
		row, _ := strconv.Atoi(parts[0])
		column, _ := strconv.Atoi(parts[1])

		return row, column
	}

	visited := map[string]bool{}

	isValidNeighbour := func(row, column int) bool {
		if row < 0 || row >= len(grid) {
			return false
		}

		if column < 0 || column >= len(grid[row]) {
			return false
		}

		if visited[pack(row, column)] {
			return false
		}

		return grid[row][column] == 0
	}

	initialCell := pack(fromRow, fromColumn)
	step := map[string][]string{initialCell: {initialCell}}
	visited[initialCell] = true

	for len(step) > 0 {
		nextStep := map[string][]string{}

		tryAddCell := func(row, column int, path []string) {
			if !isValidNeighbour(row, column) {
				return
			}

			cell := pack(row, column)
			nextStep[cell] = append(slices.Clone(path), cell)
			visited[cell] = true
		}

		for cell, path := range step {
			row, column := unpack(cell)

			if row == toRow && column == toColumn {
				return path
			}

			tryAddCell(row-1, column, path)
			tryAddCell(row+1, column, path)
			tryAddCell(row, column-1, path)
			tryAddCell(row, column+1, path)
		}

		step = nextStep
	}

	return nil // если путь не найден
}

func main() {
	grid := [][]int{
		{0, 0, 0, 0, 0, 0, 0, 0},
		{0, 0, 0, 0, 0, 0, 0, 0},
		{0, 0, 1, 1, 1, 0, 0, 0},
		{0, 0, 0, 0, 1, 0, 0, 0},
		{0, 0, 0, 0, 1, 1, 1, 1},
		{0, 0, 0, 0, 0, 0, 0, 0},
		{0, 0, 0, 0, 0, 0, 0, 0},
		{0, 0, 0, 0, 0, 0, 0, 0},
	}

	fmt.Println(len(bfs(grid, 5, 3, 2, 6)))
}
