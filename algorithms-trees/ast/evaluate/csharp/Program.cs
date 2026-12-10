var first = ASTree.BuildAst(
    new object[] { "multiply", new object[] { new object[] { "sum", new object[] { 2, 3 } }, 4 } }
);
var second = ASTree.BuildAst(
    new object[] { "sum", new object[] { 2, new object[] { "multiply", new object[] { 3, 4 } } } }
);
Console.WriteLine(first.Evaluate());
Console.WriteLine(second.Evaluate());

public enum InstructionType
{
    Argument,
    Unary,
    Multiple,
}

public class ASTree
{
    public InstructionType InstructionType { get; set; }
    public string? Operator { get; set; }
    public List<ASTree>? Children { get; set; }
    public object? Value { get; set; }

    private ASTree InnerBuildAst(
        InstructionType instruction,
        string? operatorName,
        object? args,
        object? value
    )
    {
        if (args == null && value == null)
        {
            throw new ArgumentException("У узла должно быть значение или дочерние узлы");
        }

        if (
            (args == null && instruction != InstructionType.Argument)
            || (value == null && instruction == InstructionType.Argument)
        )
        {
            throw new ArgumentException("У узла указан некорректный тип");
        }

        Operator = operatorName;
        InstructionType = instruction;
        if (instruction != InstructionType.Argument)
        {
            Value = null;
            if (instruction == InstructionType.Unary)
            {
                Children = [BuildAst(args)];
            }

            if (instruction == InstructionType.Multiple)
            {
                Children = [];
                foreach (var elem in (object[])args!)
                {
                    Children.Add(BuildAst(elem));
                }
            }
        }
        else
        {
            Children = null;
            Value = value;
        }

        return this;
    }

    public static ASTree BuildAst(object? node)
    {
        var result = new ASTree();

        if (node is object[] list)
        {
            var operatorName = (string)list[0];
            var args = list[1];
            var instruction = args is object[] ? InstructionType.Multiple : InstructionType.Unary;
            return result.InnerBuildAst(instruction, operatorName, args, null);
        }

        return result.InnerBuildAst(InstructionType.Argument, null, null, node);
    }

    public int Evaluate()
    {
        if (Children == null)
        {
            return (int)Value!;
        }

        var left = Children[0].Evaluate();
        var right = Children[1].Evaluate();
        if (Operator == "sum")
        {
            return left + right;
        }

        if (Operator == "multiply")
        {
            return left * right;
        }

        throw new InvalidOperationException("Unsupported operator");
    }
}
