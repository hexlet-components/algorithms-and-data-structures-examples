package main

import (
	"fmt"
	"strings"
)

type BinaryTreeNode struct {
	Child1 *BinaryTreeNode
	Child2 *BinaryTreeNode
	Parent *BinaryTreeNode
	Value  any
}

func main() {
	root := &BinaryTreeNode{Value: "A"}
	root.Child1 = &BinaryTreeNode{Value: "B", Parent: root}
	root.Child2 = &BinaryTreeNode{Value: "C", Parent: root}
	root.Child1.Child1 = &BinaryTreeNode{Value: "D", Parent: root.Child1}
	root.Child1.Child2 = &BinaryTreeNode{Value: "E", Parent: root.Child1}

	path := []string{}
	for node := root.Child1.Child2; node != nil; node = node.Parent {
		path = append(path, fmt.Sprint(node.Value))
	}
	fmt.Println(strings.Join(path, " "))
}
