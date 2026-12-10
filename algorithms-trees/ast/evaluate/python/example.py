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

    def evaluate(self) -> int:
        if self.children is None:
            assert isinstance(self.value, int)
            return self.value
        assert isinstance(self.children, list)
        left = self.children[0].evaluate()
        right = self.children[1].evaluate()
        if self.operator == "sum":
            return left + right
        if self.operator == "multiply":
            return left * right
        raise ValueError("Unsupported operator")


first = ASTree.build_ast(["multiply", [["sum", [2, 3]], 4]])
second = ASTree.build_ast(["sum", [2, ["multiply", [3, 4]]]])
print(first.evaluate())
print(second.evaluate())
