var list = new DoublyLinkedList();
list.InsertBegin(1);
list.InsertBegin(2);
list.InsertBegin(3);
list.InsertBegin(4);

Console.WriteLine(App.Sum(list.Fore())); // => 10

list.InsertEnd(5);
Console.WriteLine($"tail {list.Tail!.Value}");
Console.WriteLine($"sum {App.Sum(list.Fore())}");
Console.WriteLine($"removeBegin {list.RemoveBegin()}");
Console.WriteLine($"removeBegin {list.RemoveBegin()}");
Console.WriteLine($"sum {App.Sum(list.Fore())}");
Console.WriteLine($"removeBegin {list.RemoveBegin()}");
Console.WriteLine($"removeBegin {list.RemoveBegin()}");
Console.WriteLine($"removeBegin {list.RemoveBegin()}");
Console.WriteLine($"empty {(list.Head == null && list.Tail == null ? "yes" : "no")}");

public class DoublyLinkedListNode
{
    public object Value { get; set; }
    public DoublyLinkedListNode? Previous { get; set; }
    public DoublyLinkedListNode? Next { get; set; }

    public DoublyLinkedListNode(
        object value,
        DoublyLinkedListNode? previous,
        DoublyLinkedListNode? next
    )
    {
        Value = value;
        Previous = previous;
        Next = next;
    }
}

public class DoublyLinkedList
{
    public DoublyLinkedListNode? Head { get; set; } = null;
    public DoublyLinkedListNode? Tail { get; set; } = null;

    public void InsertBegin(object value)
    {
        if (Head == null)
        {
            var node = new DoublyLinkedListNode(value, null, null);
            Head = node;
            Tail = node;
        }
        else
        {
            var node = new DoublyLinkedListNode(value, null, Head);
            Head.Previous = node;
            Head = node;
        }
    }

    public void InsertEnd(object value)
    {
        if (Tail == null)
        {
            var node = new DoublyLinkedListNode(value, null, null);
            Tail = node;
            Head = node;
        }
        else
        {
            var node = new DoublyLinkedListNode(value, Tail, null);
            Tail.Next = node;
            Tail = node;
        }
    }

    public object? RemoveBegin()
    {
        if (Head == null)
        {
            return null;
        }

        var result = Head.Value;

        if (Head == Tail)
        {
            Head = null;
            Tail = null;
        }
        else
        {
            // узлов больше одного, поэтому у головы есть следующий узел
            Head = Head.Next!;
            Head.Previous = null;
        }

        return result;
    }

    public IEnumerable<object> Fore()
    {
        var current = Head;
        while (current != null)
        {
            yield return current.Value;
            current = current.Next;
        }
    }
}

public static class App
{
    public static int Sum(IEnumerable<object> items)
    {
        var result = 0;
        foreach (var item in items)
        {
            result += (int)item;
        }
        return result;
    }
}
