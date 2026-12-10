public class Main {
    public static void main(String[] args) {
        var first =
                ASTree.buildAST(
                        new Object[] {
                            "multiply", new Object[] {new Object[] {"sum", new Object[] {2, 3}}, 4}
                        });
        var second =
                ASTree.buildAST(
                        new Object[] {
                            "sum", new Object[] {2, new Object[] {"multiply", new Object[] {3, 4}}}
                        });
        System.out.println(first.evaluate());
        System.out.println(second.evaluate());
    }
}

class ASTree {
    private enum InstructionType {
        ARGUMENT,
        UNARY,
        MULTIPLE
    }

    private InstructionType instructionType;
    private String operator;
    private ASTree[] children;
    private Object value;

    public ASTree() {
        this.instructionType = null;
        this.operator = null;
        this.children = null;
        this.value = null;
    }

    private ASTree innerBuildAST(Object instruction, String operator, Object args, Object value) {
        if ((args == null && value == null) || (args != null && value != null)) {
            throw new IllegalArgumentException("У узла должно быть значение или дочерние узлы");
        }
        if ((args == null && instruction != InstructionType.ARGUMENT)
                || (value == null && instruction == InstructionType.ARGUMENT)) {

            throw new IllegalArgumentException("У узла указан некорректный тип");
        }

        this.operator = operator;
        this.instructionType = (InstructionType) instruction;
        if (this.instructionType != InstructionType.ARGUMENT) {
            this.value = null;
            if (this.instructionType == InstructionType.UNARY) {
                this.children = new ASTree[] {buildAST(args)};
            }
            if (this.instructionType == InstructionType.MULTIPLE) {
                this.children = new ASTree[((Object[]) args).length];
                for (int i = 0; i < ((Object[]) args).length; i++) {
                    this.children[i] = buildAST(((Object[]) args)[i]);
                }
            }
        } else {
            this.children = null;
            this.value = value;
        }
        return this;
    }

    public static ASTree buildAST(Object node) {
        ASTree result = new ASTree();

        if (node instanceof Object[]) {
            Object[] arr = (Object[]) node;
            String operator = (String) arr[0];
            Object args = arr[1];
            InstructionType instruction =
                    (args instanceof Object[]) ? InstructionType.MULTIPLE : InstructionType.UNARY;
            return result.innerBuildAST(instruction, operator, args, null);
        }

        return result.innerBuildAST(InstructionType.ARGUMENT, null, null, node);
    }

    public int evaluate() {
        if (children == null) {
            return ((Number) value).intValue();
        }
        int left = children[0].evaluate();
        int right = children[1].evaluate();
        if (operator.equals("sum")) {
            return left + right;
        }
        if (operator.equals("multiply")) {
            return left * right;
        }
        throw new IllegalArgumentException("Unsupported operator");
    }
}
