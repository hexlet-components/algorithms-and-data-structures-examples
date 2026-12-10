var stack = new ArrayStack<double>();
var expression = "3 2 + 4 5 + *";
var lexems = expression.Split(' ');
foreach (var lexem in lexems)
{
    double a;
    double b;
    switch (lexem)
    {
        case "+":
            b = stack.Pop();
            a = stack.Pop();
            stack.Push(a + b);
            break;
        case "-":
            b = stack.Pop();
            a = stack.Pop();
            stack.Push(a - b);
            break;
        case "*":
            b = stack.Pop();
            a = stack.Pop();
            stack.Push(a * b);
            break;
        case "/":
            b = stack.Pop();
            a = stack.Pop();
            stack.Push(a / b);
            break;
        default:
            stack.Push(double.Parse(lexem));
            break;
    }
}

Console.WriteLine(stack.Pop()); // 45

public class ArrayStack<T>
{
    private readonly List<T> items = [];

    public void Push(T item)
    {
        items.Add(item);
    }

    public T Pop()
    {
        var lastElementIndex = items.Count - 1;
        var lastElement = items[lastElementIndex];
        items.RemoveAt(lastElementIndex);
        return lastElement;
    }

    public bool IsEmpty()
    {
        return items.Count == 0;
    }
}
