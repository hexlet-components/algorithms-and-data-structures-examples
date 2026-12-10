List<int> items = [3, 1, 3, 2, 1, 3, 4, 2];
App.RemoveDuplicates(items);
Console.WriteLine(string.Join(" ", items));

public static class App
{
    public static void RemoveDuplicates(List<int> items)
    {
        HashSet<int> visited = [];

        for (var i = 0; i < items.Count; i++)
        {
            if (visited.Contains(items[i]))
            {
                items.RemoveAt(i);
                i--;
            }
            else
            {
                visited.Add(items[i]);
            }
        }
    }
}
