var list = new LinkedList();
list.Add(3);
list.Add(12);
list.Add(8);
list.Add(5);
Console.WriteLine($"length {list.Length()}");
Console.WriteLine($"contains 12 {(list.Contains(12) ? "true" : "false")}");
Console.WriteLine($"contains 7 {(list.Contains(7) ? "true" : "false")}");
list.Insert(2, 10);
list.Insert(0, 1);
list.Insert(9, 7);
Console.WriteLine($"length {list.Length()}");
Console.WriteLine($"removeAt 2 {list.RemoveAt(2)}");
Console.WriteLine($"removeAt 9 {list.RemoveAt(9)}");
Console.WriteLine($"remove {list.Remove()}");
Console.WriteLine($"remove {list.Remove()}");
Console.WriteLine($"length {list.Length()}");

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
}
