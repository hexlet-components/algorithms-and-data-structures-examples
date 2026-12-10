package main

import "fmt"

type AvlTreeNode struct {
	Left          *AvlTreeNode // ссылка на левый дочерний узел
	Right         *AvlTreeNode // ссылка на правый дочерний
	BalanceFactor int          // показатель сбалансированности
	Height        int          // высота поддерева, для нового узла задаём 1
	Parent        *AvlTreeNode // ссылка на родителя
	Value         int          // полезная нагрузка
}

func height(node *AvlTreeNode) int {
	if node == nil {
		return 0
	}
	return node.Height
}

func updateNode(node *AvlTreeNode) {
	node.Height = 1 + max(height(node.Left), height(node.Right))
	node.BalanceFactor = height(node.Left) - height(node.Right)
}

func rotateRight(node *AvlTreeNode) *AvlTreeNode {
	pivot := node.Left
	parent := node.Parent
	node.Left = pivot.Right
	if node.Left != nil {
		node.Left.Parent = node
	}
	pivot.Right = node
	pivot.Parent = parent
	node.Parent = pivot

	if parent != nil {
		if parent.Left == node {
			parent.Left = pivot
		} else {
			parent.Right = pivot
		}
	}

	updateNode(node)
	updateNode(pivot)
	return pivot
}

func main() {
	root := &AvlTreeNode{Value: 40, Height: 1}
	root.Left = &AvlTreeNode{Value: 20, Height: 1, Parent: root}
	root.Right = &AvlTreeNode{Value: 50, Height: 1, Parent: root}
	root.Left.Left = &AvlTreeNode{Value: 10, Height: 1, Parent: root.Left}
	root.Left.Right = &AvlTreeNode{Value: 30, Height: 1, Parent: root.Left}
	root.Left.Left.Left = &AvlTreeNode{Value: 5, Height: 1, Parent: root.Left.Left}

	updateNode(root.Left.Left)
	updateNode(root.Left)
	updateNode(root)
	fmt.Println(root.Value, root.BalanceFactor)

	root = rotateRight(root)
	fmt.Println(root.Value, root.BalanceFactor)
	fmt.Println(root.Right.Left.Value, root.Right.Left.Parent.Value)
}
