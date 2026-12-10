List<Valuable> valuables =
[
    new("Корона", 1.5, 150000),
    new("Кувшинчик", 4, 60000),
    new("Кувшин", 8, 80000),
    new("Шкатулка", 2, 40000),
    new("Сундучок", 8, 90000),
    new("Сундук", 12, 120000),
    new("Диадема", 1.2, 70000),
    new("Горшок с монетами", 3, 40000),
    new("Сабля", 8, 90000),
    new("Скипетр", 6, 30000),
];

App.Bruteforce(valuables, [], 20, 0.0, 0.0);
Console.WriteLine(string.Join(",", App.Names));
Console.WriteLine(App.ResultPrice);
Console.WriteLine(App.ResultWeight);

// App.Names = ["Сабля", "Горшок с монетами", "Диадема", "Шкатулка", "Кувшинчик", "Корона"]
// App.ResultPrice = 450000
// App.ResultWeight = 19.7

public record Valuable(string Name, double Weight, int Price);

public static class App
{
    public static List<string> Names { get; set; } = [];
    public static double ResultPrice { get; set; } = 0.0;
    public static double ResultWeight { get; set; } = 0.0;

    public static void Bruteforce(
        List<Valuable> valuables,
        List<Valuable> seen,
        double maxWeight,
        double sumPrice,
        double sumWeight
    )
    {
        var isLeaf = true;

        foreach (var val in valuables)
        {
            if (seen.Contains(val))
            {
                continue;
            }

            if (val.Weight + sumWeight > maxWeight)
            {
                continue;
            }

            isLeaf = false;
            seen.Add(val);
            Bruteforce(valuables, seen, maxWeight, sumPrice + val.Price, sumWeight + val.Weight);
            seen.RemoveAt(seen.Count - 1);
        }

        if (isLeaf && sumPrice >= ResultPrice)
        {
            ResultPrice = sumPrice;
            ResultWeight = sumWeight;
            Names = seen.Select(val => val.Name).ToList();
        }
    }
}
