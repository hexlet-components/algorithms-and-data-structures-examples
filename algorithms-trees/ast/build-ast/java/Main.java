public class Main {
    public static void main(String[] args) {
        Object[] structure = {
            "assign",
            new Object[] {
                "a",
                new Object[] {
                    "sum",
                    new Object[] {
                        new Object[] {"multiply", new Object[] {5, 10}},
                        new Object[] {"sqrt", 6}
                    }
                }
            }
        };

        var tree = ASTree.buildAST(structure);

        System.out.println(tree.getInstructionType());
        System.out.println(tree.getOperator());
        System.out.println(tree.getChildrenCount());
        System.out.println(tree.getChildValue(0));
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

    public String getInstructionType() {
        return instructionType.name().toLowerCase();
    }

    public String getOperator() {
        return operator;
    }

    public int getChildrenCount() {
        return children.length;
    }

    public Object getChildValue(int index) {
        return children[index].value;
    }
}
