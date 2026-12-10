object[] structure =
[
    "assign",
    new object[]
    {
        "a",
        new object[]
        {
            "sum",
            new object[]
            {
                new object[] { "multiply", new object[] { 5, 10 } },
                new object[] { "sqrt", 6 },
            },
        },
    },
];
var tree = ASTree.BuildAst(structure);

Console.WriteLine(tree.InstructionType.ToString().ToLowerInvariant()); // => Multiple
Console.WriteLine(tree.Operator); // => assign
Console.WriteLine(tree.Children!.Count); // => 2
Console.WriteLine(tree.Children[0].Value); // => a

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
}
