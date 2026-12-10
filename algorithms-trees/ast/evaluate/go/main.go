package main

import "fmt"

const (
	Argument = "argument"
	Unary    = "unary"
	Multiple = "multiple"
)

type ASTree struct {
	InstructionType string
	Operator        string
	Children        []*ASTree
	Value           any
}

func (tree *ASTree) innerBuildAST(instruction, operator string, args, value any) *ASTree {
	if args == nil && value == nil {
		panic("У узла должно быть значение или дочерние узлы")
	}

	if (args == nil && instruction != Argument) || (value == nil && instruction == Argument) {
		panic("У узла указан некорректный тип")
	}

	tree.Operator = operator
	tree.InstructionType = instruction

	if instruction == Argument {
		tree.Children = nil
		tree.Value = value

		return tree
	}

	tree.Value = nil

	if instruction == Unary {
		tree.Children = []*ASTree{BuildAST(args)}

		return tree
	}

	for _, elem := range args.([]any) {
		tree.Children = append(tree.Children, BuildAST(elem))
	}

	return tree
}

func BuildAST(node any) *ASTree {
	result := &ASTree{}

	list, ok := node.([]any)
	if !ok {
		return result.innerBuildAST(Argument, "", nil, node)
	}

	operator := list[0].(string)
	args := list[1]
	instruction := Unary

	if _, ok := args.([]any); ok {
		instruction = Multiple
	}

	return result.innerBuildAST(instruction, operator, args, nil)
}

func (tree *ASTree) Evaluate() int {
	if tree.Children == nil {
		return tree.Value.(int)
	}
	left := tree.Children[0].Evaluate()
	right := tree.Children[1].Evaluate()
	if tree.Operator == "sum" {
		return left + right
	}
	if tree.Operator == "multiply" {
		return left * right
	}
	panic("Unsupported operator")
}

func main() {
	first := BuildAST([]any{"multiply", []any{[]any{"sum", []any{2, 3}}, 4}})
	second := BuildAST([]any{"sum", []any{2, []any{"multiply", []any{3, 4}}}})
	fmt.Println(first.Evaluate())
	fmt.Println(second.Evaluate())
}
