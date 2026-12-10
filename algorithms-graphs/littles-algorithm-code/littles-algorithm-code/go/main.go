package main

import (
	"fmt"
	"math"
	"slices"
	"strings"
)

type Node struct {
	Matrix [][]float64
	Bound  float64
	Route  [][2]int
}

func cloneMatrix(matrix [][]float64) [][]float64 {
	clone := make([][]float64, len(matrix))

	for i, row := range matrix {
		clone[i] = slices.Clone(row)
	}

	return clone
}

func sumFinites(values []float64) float64 {
	sum := 0.0

	for _, value := range values {
		if !math.IsInf(value, 0) {
			sum += value
		}
	}

	return sum
}

func rowMins(matrix [][]float64) []float64 {
	mins := make([]float64, len(matrix))

	for i, row := range matrix {
		mins[i] = slices.Min(row)
	}

	return mins
}

func columnMins(matrix [][]float64) []float64 {
	mins := make([]float64, len(matrix))

	for column := range matrix {
		mins[column] = matrix[0][column]

		for row := range matrix {
			mins[column] = math.Min(mins[column], matrix[row][column])
		}
	}

	return mins
}

func reduceRows(matrix [][]float64, mins []float64) {
	for row := range matrix {
		if math.IsInf(mins[row], 0) {
			continue
		}

		for column := range matrix {
			matrix[row][column] -= mins[row]
		}
	}
}

func reduceColumns(matrix [][]float64, mins []float64) {
	for row := range matrix {
		for column := range matrix {
			if !math.IsInf(mins[column], 0) {
				matrix[row][column] -= mins[column]
			}
		}
	}
}

func reduce(matrix [][]float64) float64 {
	rows := rowMins(matrix)
	reduceRows(matrix, rows)

	columns := columnMins(matrix)
	reduceColumns(matrix, columns)

	return sumFinites(rows) + sumFinites(columns)
}

func (node *Node) CellWithMaxPenalty() (int, int, float64) {
	maxPenalty := math.Inf(-1)
	cellRow, cellColumn := -1, -1
	size := len(node.Matrix)

	for row := 0; row < size; row++ {
		for column := 0; column < size; column++ {
			if node.Matrix[row][column] != 0 {
				continue
			}

			rowMin, columnMin := math.Inf(1), math.Inf(1)

			for i := 0; i < size; i++ {
				if !math.IsInf(node.Matrix[row][i], 0) && i != column {
					rowMin = math.Min(rowMin, node.Matrix[row][i])
				}

				if !math.IsInf(node.Matrix[i][column], 0) && i != row {
					columnMin = math.Min(columnMin, node.Matrix[i][column])
				}
			}

			penalty := rowMin + columnMin

			if maxPenalty < penalty {
				maxPenalty = penalty
				cellRow, cellColumn = row, column
			}
		}
	}

	return cellRow, cellColumn, maxPenalty
}

func findNextStartCity(edges [][2]int, startCity int) int {
	return slices.IndexFunc(edges, func(edge [2]int) bool { return edge[1] == startCity })
}

func findNextEndCity(edges [][2]int, endCity int) int {
	return slices.IndexFunc(edges, func(edge [2]int) bool { return edge[0] == endCity })
}

func closeEdges(route [][2]int) [][2]int {
	result := [][2]int{}
	edges := slices.Clone(route)

	for len(edges) > 0 {
		length := 1
		startCity, endCity := edges[0][0], edges[0][1]
		edges = edges[1:]

		for index := findNextStartCity(edges, startCity); index != -1; index = findNextStartCity(edges, startCity) {
			length++
			startCity = edges[index][0]
			edges = slices.Delete(edges, index, index+1)
		}

		for index := findNextEndCity(edges, endCity); index != -1; index = findNextEndCity(edges, endCity) {
			length++
			endCity = edges[index][1]
			edges = slices.Delete(edges, index, index+1)
		}

		if length >= 2 {
			result = append(result, [2]int{endCity, startCity})
		}
	}

	return result
}

func makeChildren(minNode *Node) (*Node, *Node) {
	row, column, leftPenalty := minNode.CellWithMaxPenalty()

	leftMatrix := cloneMatrix(minNode.Matrix)
	leftMatrix[row][column] = math.Inf(1)
	reduce(leftMatrix)
	leftChild := &Node{Matrix: leftMatrix, Bound: minNode.Bound + leftPenalty, Route: slices.Clone(minNode.Route)}

	rightMatrix := cloneMatrix(minNode.Matrix)
	rightMatrix[column][row] = math.Inf(1)

	for i := range rightMatrix {
		rightMatrix[row][i] = math.Inf(1)
		rightMatrix[i][column] = math.Inf(1)
	}

	rightRoute := append(slices.Clone(minNode.Route), [2]int{row, column})

	for _, edge := range closeEdges(rightRoute) {
		rightMatrix[edge[0]][edge[1]] = math.Inf(1)
	}

	rightPenalty := reduce(rightMatrix)
	rightChild := &Node{Matrix: rightMatrix, Bound: minNode.Bound + rightPenalty, Route: rightRoute}

	return leftChild, rightChild
}

type Record struct {
	Length float64
	Route  [][2]int
}

func little(matrix [][]float64) *Record {
	rootMatrix := cloneMatrix(matrix)
	minBound := reduce(rootMatrix)
	priorityQueue := []*Node{{Matrix: rootMatrix, Bound: minBound, Route: [][2]int{}}}

	var record *Record

	for len(priorityQueue) > 0 {
		minIndex := 0

		for i, node := range priorityQueue {
			if node.Bound < priorityQueue[minIndex].Bound {
				minIndex = i
			}
		}

		minNode := priorityQueue[minIndex]
		priorityQueue = slices.Delete(priorityQueue, minIndex, minIndex+1)

		if record != nil && record.Length <= minNode.Bound {
			break
		}

		if len(minNode.Route) == len(matrix)-2 {
			for row := range matrix {
				for column := range matrix {
					if !math.IsInf(minNode.Matrix[row][column], 0) {
						minNode.Bound += minNode.Matrix[row][column]
						minNode.Route = append(minNode.Route, [2]int{row, column})
					}
				}
			}

			if record == nil || record.Length > minNode.Bound {
				record = &Record{Length: minNode.Bound, Route: minNode.Route}
			}

			continue
		}

		leftChild, rightChild := makeChildren(minNode)
		priorityQueue = append(priorityQueue, leftChild, rightChild)
	}

	return record
}

func main() {
	inf := math.Inf(1)
	matrix := [][]float64{
		{inf, 27, 43, 16, 30, 26},
		{7, inf, 16, 1, 30, 25},
		{20, 13, inf, 35, 5, 0},
		{21, 16, 25, inf, 18, 18},
		{12, 46, 27, 48, inf, 5},
		{23, 5, 5, 9, 5, inf},
	}

	record := little(matrix)
	fmt.Println(record.Length) // 63

	edges := []string{}

	for _, edge := range record.Route {
		edges = append(edges, fmt.Sprintf("%d-%d", edge[0], edge[1]))
	}

	fmt.Println(strings.Join(edges, " ")) // 0-3 1-0 4-5 2-4 3-2 5-1
}
