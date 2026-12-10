Dictionary<string, object>[] products =
[
    new()
    {
        ["name"] = "Телевизор",
        ["price"] = 100000,
        ["rating"] = 9.1,
    },
    new()
    {
        ["name"] = "Холодильник",
        ["price"] = 20000,
        ["rating"] = 8.3,
    },
    new()
    {
        ["name"] = "Пылесос",
        ["price"] = 14000,
        ["rating"] = 7.5,
    },
    new()
    {
        ["name"] = "Стиральная машина",
        ["price"] = 30000,
        ["rating"] = 9.2,
    },
    new()
    {
        ["name"] = "Миелофон",
        ["price"] = 200000,
        ["rating"] = 8.7,
    },
    new()
    {
        ["name"] = "Микроволновка",
        ["price"] = 7000,
        ["rating"] = 8.2,
    },
    new()
    {
        ["name"] = "Проигрыватель",
        ["price"] = 20000,
        ["rating"] = 9.0,
    },
    new()
    {
        ["name"] = "Посудомоечная машина",
        ["price"] = 80000,
        ["rating"] = 7.8,
    },
    new()
    {
        ["name"] = "Мультиварка",
        ["price"] = 5000,
        ["rating"] = 7.1,
    },
];

App.BubbleSort(products, App.CompareByPrice);
Console.WriteLine(App.Names(products));

App.BubbleSort(products, App.CompareByRating);
Console.WriteLine(App.Names(products));

public static class App
{
    public static int CompareByPrice(
        Dictionary<string, object> item1,
        Dictionary<string, object> item2
    )
    {
        var price1 = (int)item1["price"];
        var price2 = (int)item2["price"];

        if (price1 < price2)
        {
            return -1;
        }
        else if (price1 == price2)
        {
            return 0;
        }
        else
        {
            return 1;
        }
    }

    public static int CompareByRating(
        Dictionary<string, object> item1,
        Dictionary<string, object> item2
    )
    {
        var rating1 = (double)item1["rating"];
        var rating2 = (double)item2["rating"];

        if (rating1 < rating2)
        {
            return -1;
        }
        else if (rating1 == rating2)
        {
            return 0;
        }
        else
        {
            return 1;
        }
    }

    public static void BubbleSort(
        Dictionary<string, object>[] items,
        Func<Dictionary<string, object>, Dictionary<string, object>, int> comparator
    )
    {
        for (var limit = items.Length - 1; limit > 0; limit--)
        {
            for (var i = 0; i < limit; i++)
            {
                if (comparator(items[i], items[i + 1]) > 0)
                {
                    var temporary = items[i];
                    items[i] = items[i + 1];
                    items[i + 1] = temporary;
                }
            }
        }
    }

    public static string Names(Dictionary<string, object>[] items)
    {
        return string.Join(", ", items.Select(item => (string)item["name"]));
    }
}
