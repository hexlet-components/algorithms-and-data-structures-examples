package main

import (
	"fmt"
	"math"
	"slices"
	"strings"
)

type step struct {
	Priority float64
	Elapsed  int
	Cell     string
	Path     []string
}

func astar(grid [][]int, fromRow, fromColumn, toRow, toColumn int) []string {
	pack := func(row, column int) string {
		return fmt.Sprintf("%d:%d", row, column)
	}

	unpack := func(cell string) (int, int) {
		var row, column int
		if _, err := fmt.Sscanf(cell, "%d:%d", &row, &column); err != nil {
			panic(err)
		}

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

		return !visited[pack(row, column)]
	}

	minDistance := func(fromRow, fromColumn, toRow, toColumn int) float64 {
		return math.Hypot(float64(toRow-fromRow), float64(toColumn-fromColumn))
	}

	priorityQueue := []step{{
		Priority: minDistance(fromRow, fromColumn, toRow, toColumn),
		Cell:     pack(fromRow, fromColumn),
	}}

	for len(priorityQueue) > 0 {
		minIndex := 0

		for i, item := range priorityQueue {
			if item.Priority < priorityQueue[minIndex].Priority {
				minIndex = i
			}
		}

		top := priorityQueue[minIndex]
		priorityQueue = slices.Delete(priorityQueue, minIndex, minIndex+1)

		row, column := unpack(top.Cell)
		path := append(slices.Clone(top.Path), top.Cell)

		if row == toRow && column == toColumn {
			return path
		}

		visited[top.Cell] = true

		tryAddCell := func(nextRow, nextColumn int) {
			if !isValidNeighbour(nextRow, nextColumn) {
				return
			}

			elapsed := top.Elapsed + grid[nextRow][nextColumn]
			remaining := minDistance(nextRow, nextColumn, toRow, toColumn)

			priorityQueue = append(priorityQueue, step{
				Priority: float64(elapsed) + remaining,
				Elapsed:  elapsed,
				Cell:     pack(nextRow, nextColumn),
				Path:     path,
			})
		}

		tryAddCell(row-1, column)
		tryAddCell(row+1, column)
		tryAddCell(row, column-1)
		tryAddCell(row, column+1)
	}

	return nil
}

func main() {
	grid := [][]int{
		{1, 1, 2, 2, 2, 2, 2, 2, 2, 1},
		{1, 1, 2, 2, 2, 2, 2, 2, 2, 1},
		{1, 1, 1, 999, 999, 999, 999, 2, 2, 1},
		{1, 1, 1, 1, 1, 3, 999, 2, 1, 1},
		{1, 1, 1, 1, 1, 3, 999, 1, 1, 3},
		{1, 1, 1, 1, 2, 3, 999, 1, 2, 3},
		{1, 1, 1, 1, 2, 3, 999, 1, 3, 4},
		{1, 1, 1, 1, 1, 3, 3, 1, 3, 4},
		{1, 1, 1, 1, 1, 3, 3, 1, 3, 4},
		{1, 1, 1, 1, 1, 1, 1, 1, 1, 4},
	}

	fmt.Println(strings.Join(astar(grid, 5, 4, 0, 9), " ")) // 5:4 6:4 7:4 7:5 7:6 7:7 6:7 5:7 4:7 4:8 3:8 3:9 2:9 1:9 0:9
}
