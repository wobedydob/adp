using System;
using System.Linq;
using Adp.Benchmarks.Searching;
using Adp.Searching;

if (args.Length == 0)
{
    BinarySearchBenchmark.Run();
    return;
}

string[] items = args[0].Split(',');
string target = args[1];

// Search for numbers when everything is a number, otherwise for text.
if (items.Append(target).All(item => int.TryParse(item, out _)))
{
    Show(items.Select(int.Parse).ToArray(), int.Parse(target));
}
else
{
    Show(items, target);
}

static void Show<T>(T[] array, T target) where T : IComparable<T>
{
    int width = Math.Max(5, array.Max(item => $"{item}".Length) + 2);

    Console.Write("index: ");
    for (int i = 0; i < array.Length; i++)
    {
        Console.Write($"{i}".PadLeft(width));
    }
    Console.WriteLine();

    Console.Write("array: ");
    for (int i = 0; i < array.Length; i++)
    {
        Console.Write($"{array[i]}".PadLeft(width));
    }
    Console.WriteLine();

    Console.WriteLine();
    Console.WriteLine($"target: {target}");

    int result = BinarySearch.Search(array, target, Console.WriteLine);

    if (result == -1)
    {
        Console.WriteLine("result: -1 (not found)");
    }
    else
    {
        Console.WriteLine($"result: {result} (found at index {result})");
    }
}
