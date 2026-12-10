package main

import (
	"fmt"
	"strings"
)

type BinaryTreeNode struct {
	Left   *BinaryTreeNode // ссылка на левый дочерний узел
	Right  *BinaryTreeNode // ссылка на правый дочерний
	Parent *BinaryTreeNode // ссылка на родителя
	Value  int             // полезная нагрузка
}

func collectPaths(node *BinaryTreeNode, path []int) [][]int {
	if node == nil {
		return nil
	}
	nextPath := append(append([]int{}, path...), node.Value)
	if node.Left == nil && node.Right == nil {
		return [][]int{nextPath}
	}
	return append(collectPaths(node.Left, nextPath), collectPaths(node.Right, nextPath)...)
}

func main() {
	root := &BinaryTreeNode{Value: 8}
	root.Left = &BinaryTreeNode{Value: 3, Parent: root}
	root.Right = &BinaryTreeNode{Value: 10, Parent: root}
	root.Left.Left = &BinaryTreeNode{Value: 1, Parent: root.Left}
	root.Left.Right = &BinaryTreeNode{Value: 6, Parent: root.Left}

	paths := collectPaths(root, nil)
	for _, path := range paths {
		fmt.Println(strings.Trim(fmt.Sprint(path), "[]"))
	}
}
