package main

import (
	"cmp"
	"fmt"
	"slices"
)

type KDTreeNode struct {
	Obj       map[string]float64
	Dimension int
	Right     *KDTreeNode
	Left      *KDTreeNode
	Parent    *KDTreeNode
}

func BuildTree(points []map[string]float64, depth int, dimensions []string, parent *KDTreeNode) *KDTreeNode {
	dim := depth % len(dimensions)

	if len(points) == 0 {
		return nil
	}

	if len(points) == 1 {
		return &KDTreeNode{Obj: points[0], Dimension: dim, Parent: parent}
	}

	sorted := slices.Clone(points)
	slices.SortFunc(sorted, func(a, b map[string]float64) int {
		return cmp.Compare(a[dimensions[dim]], b[dimensions[dim]])
	})

	median := len(sorted) / 2
	node := &KDTreeNode{Obj: sorted[median], Dimension: dim, Parent: parent}
	node.Left = BuildTree(sorted[:median], depth+1, dimensions, node)
	node.Right = BuildTree(sorted[median+1:], depth+1, dimensions, node)

	return node
}

func main() {
	points := []map[string]float64{
		{"x": 1, "y": 2},
		{"x": 3, "y": 4},
		{"x": 5, "y": 6},
		{"x": 7, "y": 8},
	}

	tree := BuildTree(points, 0, []string{"x", "y"}, nil)
	fmt.Println(tree.Obj["x"], tree.Obj["y"])
	fmt.Println(tree.Left.Obj["x"], tree.Left.Obj["y"])
	fmt.Println(tree.Right.Obj["x"], tree.Right.Obj["y"])
	fmt.Println(tree.Left.Left.Obj["x"], tree.Left.Left.Obj["y"])
}
