package main

import "fmt"

type BinaryTreeNode struct {
	Left   *BinaryTreeNode // ссылка на левый дочерний узел
	Right  *BinaryTreeNode // ссылка на правый дочерний
	Parent *BinaryTreeNode // ссылка на родителя
	Value  int             // полезная нагрузка
}

func (node *BinaryTreeNode) TraverseRecursive(current *BinaryTreeNode) {
	if current == nil {
		return
	}

	fmt.Printf("node = %d\n", current.Value)

	node.TraverseRecursive(current.Left)
	node.TraverseRecursive(current.Right)
}

func (node *BinaryTreeNode) TraverseWithStack() {
	stack := []*BinaryTreeNode{node}

	for len(stack) > 0 {
		currentNode := stack[len(stack)-1]
		stack = stack[:len(stack)-1]

		fmt.Printf("node = %d\n", currentNode.Value)

		if currentNode.Right != nil {
			stack = append(stack, currentNode.Right)
		}

		if currentNode.Left != nil {
			stack = append(stack, currentNode.Left)
		}
	}
}

func (node *BinaryTreeNode) TraverseWithQueue() {
	queue := []*BinaryTreeNode{node}

	for len(queue) > 0 {
		currentNode := queue[0]
		queue = queue[1:]

		fmt.Printf("node = %d\n", currentNode.Value)

		if currentNode.Left != nil {
			queue = append(queue, currentNode.Left)
		}

		if currentNode.Right != nil {
			queue = append(queue, currentNode.Right)
		}
	}
}

func main() {
	root := &BinaryTreeNode{Value: 8}
	root.Left = &BinaryTreeNode{Value: 3, Parent: root}
	root.Right = &BinaryTreeNode{Value: 10, Parent: root}
	root.Left.Left = &BinaryTreeNode{Value: 1, Parent: root.Left}
	root.Left.Right = &BinaryTreeNode{Value: 6, Parent: root.Left}

	fmt.Println("recursive")
	root.TraverseRecursive(root)
	fmt.Println("stack")
	root.TraverseWithStack()
	fmt.Println("queue")
	root.TraverseWithQueue()
}
