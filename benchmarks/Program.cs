using System;
using System.Linq;
using Adp.Benchmarks.Searching;
using Adp.Searching;

if (args.Length == 0)
{
    BinarySearchBenchmark.Run();
    return;
}

int[] numbers = args[0].Split(',').Select(int.Parse).ToArray();
int target = int.Parse(args[1]);

Console.Write("index: ");
for (int i = 0; i < numbers.Length; i++)
{
    Console.Write($"{i,5}");
}
Console.WriteLine();

Console.Write("array: ");
for (int i = 0; i < numbers.Length; i++)
{
    Console.Write($"{numbers[i],5}");
}
Console.WriteLine();

Console.WriteLine();
Console.WriteLine($"target: {target}");

int result = BinarySearch.Search(numbers, target);

if (result == -1)
{
    Console.WriteLine("result: -1 (not found)");
}
else
{
    Console.WriteLine($"result: {result} (found at index {result})");
}
