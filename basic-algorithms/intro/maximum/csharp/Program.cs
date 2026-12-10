Console.WriteLine(Maximum([47, 19, 82, 35]));

static int Maximum(int[] values)
{
    var best = values[0];
    foreach (var value in values)
    {
        if (value > best)
        {
            best = value;
        }
    }
    return best;
}
