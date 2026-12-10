var app = new App();
app.SetCapital(881, "Вена");
app.SetCapital(1237, "Берлин");
app.SetCapital(1323, "Вильнюс");
app.SetCapital(1614, "Тирана");
app.SetCapital(1167, "Копенгаген");
app.SetCapital(963, "Люксембург");
app.SetCapital(1067, "Минск");
app.SetCapital(1191, "Дублин");
app.SetCapital(1275, "Амстердам");
app.SetCapital(752, "Ватикан");
app.SetCapital(1786, "Рейкьявик");
app.SetCapital(1200, "Варшава");
app.SetCapital(1872, "Будапешт");
app.SetCapital(856, "Мадрид");
app.SetCapital(1147, "Москва");
Console.WriteLine(app.GetCapital(1167)); // Копенгаген
Console.WriteLine(app.GetCapital(1067)); // Минск
Console.WriteLine(app.GetCapital(1191)); // Дублин
Console.WriteLine(app.GetCapital(1999) ?? "none"); // none

public class App
{
    private LinkedList[] capitals = new LinkedList[100];

    public void SetCapital(int year, string city)
    {
        var index = year % capitals.Length;
        if (capitals[index] == null)
        {
            capitals[index] = new LinkedList();
        }

        capitals[index].Append(new object[] { year, city });
    }

    public string? GetCapital(int year)
    {
        var index = year % capitals.Length;

        if (capitals[index] == null)
        {
            return null;
        }

        for (var node = capitals[index].Head; node != null; node = node.Next)
        {
            var casted = (object[])node.Value;
            if ((int)casted[0] == year)
            {
                return (string)casted[1];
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
