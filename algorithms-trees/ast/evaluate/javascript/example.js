const instructionType = { ARGUMENT: "argument", UNARY: "unary", MULTIPLE: "multiple" };

class ASTree {
  constructor() {
    this.instructionType = null;
    this.operator = null;
    this.children = null;
    this.value = null;
  }

  _innerBuildAST(instruction, operator, args, value = null) {
    if (args === null && value === null) {
      throw new Error("У узла должно быть значение или дочерние узлы");
    }
    if (
      (args === null && instruction !== "ARGUMENT") ||
      (value === null && instruction === "ARGUMENT")
    ) {
      throw new Error("У узла указан некорректный тип");
    }

    this.operator = operator;
    this.instructionType = instruction;
    if (this.instructionType !== "ARGUMENT") {
      this.value = null;
      if (this.instructionType === "UNARY") {
        this.children = ASTree.buildAST(args);
      }
      if (this.instructionType === "MULTIPLE") {
        this.children = [];
        for (const elem of args) {
          this.children.push(ASTree.buildAST(elem));
        }
      }
    } else {
      this.children = null;
      this.value = value;
    }
    return this;
  }

  static buildAST(node) {
    const result = new ASTree();

    if (Array.isArray(node)) {
      const operator = node[0];
      const args = node[1];
      const instruction = Array.isArray(args) ? "MULTIPLE" : "UNARY";
      return result._innerBuildAST(instruction, operator, args);
    }

    return result._innerBuildAST("ARGUMENT", null, null, node);
  }

  evaluate() {
    if (this.children === null) {
      return this.value;
    }
    const left = this.children[0].evaluate();
    const right = this.children[1].evaluate();
    if (this.operator === "sum") {
      return left + right;
    }
    if (this.operator === "multiply") {
      return left * right;
    }
    throw new Error("Unsupported operator");
  }
}

const first = ASTree.buildAST(["multiply", [["sum", [2, 3]], 4]]);
const second = ASTree.buildAST(["sum", [2, ["multiply", [3, 4]]]]);
console.log(first.evaluate());
console.log(second.evaluate());
