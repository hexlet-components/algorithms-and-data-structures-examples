int[] items = [57, 10, 52, 43, 55, 93, 34, 24, 99];
App.Quicksort(items);
Console.WriteLine($"[{string.Join(", ", items)}]");

// => [10, 24, 34, 43, 52, 55, 57, 93, 99]

public static class App
{
    public static int Partition(int[] items, int left, int right, int pivot)
    {
        while (true)
        {
            while (items[left] < pivot)
            {
                left++;
            }

            while (items[right] > pivot)
            {
                right--;
            }

            if (left >= right)
            {
                return right + 1;
            }

            var temporary = items[left];
            items[left] = items[right];
            items[right] = temporary;

            left++;
            right--;
        }
    }

    public static void Sort(int[] items, int left, int right)
    {
        var length = right - left + 1;

        if (length < 2)
        {
            return;
        }

        var pivot = items[left];

        var splitIndex = Partition(items, left, right, pivot);
        Sort(items, left, splitIndex - 1);
        Sort(items, splitIndex, right);
    }

    public static void Quicksort(int[] items)
    {
        Sort(items, 0, items.Length - 1);
    }
}
