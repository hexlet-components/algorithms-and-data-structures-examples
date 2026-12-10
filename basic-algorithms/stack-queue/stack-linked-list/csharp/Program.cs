var stack = new Stack();
stack.Push(1);
stack.Push(2);
stack.Push(3);
Console.WriteLine(stack.Pop()); // 3
Console.WriteLine(stack.Pop()); // 2
Console.WriteLine(stack.IsEmpty() ? "empty" : "not empty"); // not empty
Console.WriteLine(stack.Pop()); // 1
Console.WriteLine(stack.IsEmpty() ? "empty" : "not empty"); // empty

public class Stack
{
    private readonly LinkedList items = new LinkedList();

    public void Push(object value)
    {
        items.Add(value);
    }

    public object? Pop()
    {
        return items.Remove();
    }

    public bool IsEmpty()
    {
        return items.Head == null;
    }
}

public class LinkedListNode
{
    public object Value { get; set; }
    public LinkedListNode? Next { get; set; }

    public LinkedListNode(object value, LinkedListNode? next)
    {
        Value = value;
        Next = next;
    }
}

public class LinkedList
{
    public LinkedListNode? Head { get; set; } = null;

    public void Add(object value)
    {
        Head = new LinkedListNode(value, Head);
    }

    public void Insert(int index, object value)
    {
        if (Head == null)
        {
            Head = new LinkedListNode(value, null);
        }
        else if (index == 0)
        {
            Add(value);
        }
        else
        {
            var current = Head;
            while (current.Next != null && index > 1)
            {
                current = current.Next;
                index = index - 1;
            }

            current.Next = new LinkedListNode(value, current.Next);
        }
    }

    public bool Contains(object value)
    {
        var current = Head;
        while (current != null)
        {
            if (current.Value.Equals(value))
            {
                return true;
            }

            current = current.Next;
        }

        return false;
    }

    public int Length()
    {
        var result = 0;
        var current = Head;

        while (current != null)
        {
            result = result + 1;
            current = current.Next;
        }

        return result;
    }

    public object? Remove()
    {
        if (Head == null)
        {
            return null;
        }

        var value = Head.Value;
        Head = Head.Next;

        return value;
    }

    public object? RemoveAt(int index)
    {
        if (Head == null)
        {
            return null;
        }
        else if (index == 0 || Head.Next == null)
        {
            return Remove();
        }
        else
        {
            var current = Head;
            // Head.Next проверен выше, поэтому у current есть следующий узел
            while (current.Next!.Next != null && index > 1)
            {
                current = current.Next;
                index = index - 1;
            }

            var value = current.Next.Value;
            current.Next = current.Next.Next;

            return value;
        }
    }

    public void Append(object value)
    {
        Insert(Length(), value);
    }
}
