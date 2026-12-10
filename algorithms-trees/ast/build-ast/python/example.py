class ASTree:
    def __init__(self) -> None:
        self.instructionType: str | None = None
        self.operator: str | None = None
        self.children: list[ASTree] | ASTree | None = None
        self.value: int | str | None = None

    def _inner_build_ast(
        self,
        instruction: str,
        operator: str | None,
        args: list | int | str | None,
        value: int | str | None = None,
    ) -> ASTree:
        if args is None and value is None:
            raise Exception("У узла должно быть значение или дочерние узлы")
        if (args is None and instruction != "ARGUMENT") or (
            value is None and instruction == "ARGUMENT"
        ):
            raise Exception("У узла указан некорректный тип")

        self.operator = operator
        self.instructionType = instruction
        if self.instructionType != "ARGUMENT":
            self.value = None
            if self.instructionType == "UNARY":
                assert args is not None
                self.children = ASTree.build_ast(args)
            if self.instructionType == "MULTIPLE":
                assert isinstance(args, list)
                self.children = []
                for elem in args:
                    self.children.append(ASTree.build_ast(elem))
        else:
            self.children = None
            self.value = value
        return self

    @staticmethod
    def build_ast(node: list | int | str) -> ASTree:
        result = ASTree()

        if isinstance(node, list):
            operator = node[0]
            args = node[1]
            instruction = "MULTIPLE" if isinstance(args, list) else "UNARY"
            return result._inner_build_ast(instruction, operator, args)

        return result._inner_build_ast("ARGUMENT", None, None, node)


structure = ["assign", ["a", ["sum", [["multiply", [5, 10]], ["sqrt", 6]]]]]
tree = ASTree.build_ast(structure)
assert isinstance(tree.children, list)
assert tree.instructionType is not None
print(tree.instructionType.lower())
print(tree.operator)
print(len(tree.children))
print(tree.children[0].value)
