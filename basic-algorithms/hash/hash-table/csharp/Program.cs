var table = new HashTable();
for (var i = 0; i < 150; i++)
{
    table.Set($"key{i}", i);
}
table.Set("key7", 700);
Console.WriteLine(table.Get("key7")); // 700
Console.WriteLine(table.Get("key42")); // 42
Console.WriteLine(table.Get("key149")); // 149
Console.WriteLine(table.Get("missing") ?? "none"); // none

public class HashTable
{
    public LinkedList[] Table { get; set; } = new LinkedList[0];
    public int Count { get; set; } = 0;

    private int Hash(string s)
    {
        var k = 65537L;
        var m = (int)Math.Pow(2, 20);

        var result = 0L;
        var power = 1L;

        for (var i = 0; i < s.Length; i++)
        {
            result = (result + power * s[i]) % m;
            power = (power * k) % m;
        }

        return (int)result;
    }

    public int CalculateIndex(LinkedList[] table, string key)
    {
        return Hash(key) % table.Length;
    }

    private void RebuildTableIfNeed()
    {
        if (Table.Length == 0)
        {
            Table = new LinkedList[128];
            return;
        }
        var loadFactor = (double)Count / Table.Length;
        if (loadFactor >= 0.8)
        {
            var newTable = new LinkedList[Table.Length * 2];
            foreach (var list in Table)
            {
                if (list == null)
                {
                    continue;
                }
                for (var node = list.Head; node != null; node = node.Next)
                {
                    var casted = (object[])node.Value;
                    var newIndex = CalculateIndex(newTable, (string)casted[0]);
                    if (newTable[newIndex] == null)
                    {
                        newTable[newIndex] = new LinkedList();
                    }

                    newTable[newIndex].Append(casted);
                }
            }

            Table = newTable;
        }
    }

    public void Set(string key, object value)
    {
        RebuildTableIfNeed();
        var index = CalculateIndex(Table, key);

        if (Table[index] == null)
        {
            Table[index] = new LinkedList();
        }

        for (var node = Table[index].Head; node != null; node = node.Next)
        {
            var pair = (object[])node.Value;
            if (pair[0].Equals(key))
            {
                pair[1] = value;
                return;
            }
        }

        Table[index].Append(new object[] { key, value });
        Count++;
    }

    public object? Get(string key)
    {
        if (Table.Length == 0)
        {
            return null;
        }
        var index = CalculateIndex(Table, key);
        if (Table[index] == null)
        {
            return null;
        }

        for (var node = Table[index].Head; node != null; node = node.Next)
        {
            var casted = (object[])node.Value;
            if (casted[0].Equals(key))
            {
                return casted[1];
            }
        }

        return null;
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
