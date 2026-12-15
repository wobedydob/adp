using System;
using System.Diagnostics;
using System.Numerics;
using Adp.Searching;

namespace Adp.Benchmarks.Searching;

public static class BinarySearchBenchmark
{
    private const int Rounds = 10;
    private const int SearchesPerRound = 1_000_000;
    private const int Seed = 42;

    private static readonly int[] Sizes = [1_000, 10_000, 100_000, 1_000_000, 10_000_000];

    public static void Run()
    {
        WarmUp();

        Console.WriteLine("Binary search, nanoseconds per search");
        Console.WriteLine($"fastest of {Rounds} rounds, {SearchesPerRound:N0} searches per round");
        Console.WriteLine();
        Console.WriteLine($"{"size",12}{"max steps",12}{"best case",12}{"found",12}{"not found",12}");

        foreach (int size in Sizes)
        {
            int[] array = CreateSortedArray(size);

            double bestCase = Measure(array, CreateMiddleTargets(array), shouldFind: true);
            double found = Measure(array, CreateExistingTargets(array), shouldFind: true);
            double notFound = Measure(array, CreateMissingTargets(array), shouldFind: false);

            // every step halves the array, so this is log2(size) rounded down, plus one
            int maxSteps = BitOperations.Log2((uint)size) + 1;

            Console.WriteLine($"{size,12:N0}{maxSteps,12}{bestCase,12:F1}{found,12:F1}{notFound,12:F1}");
        }
    }

    // .NET first runs a quick, unoptimized version of a method and replaces it while running.
    // Without a warm up, the first size would be measured on that slow version.
    private static void WarmUp()
    {
        int[] array = CreateSortedArray(1_000);
        int[] targets = CreateExistingTargets(array)[..1_000];
        long start = Stopwatch.GetTimestamp();

        while (Stopwatch.GetElapsedTime(start) < TimeSpan.FromSeconds(1))
        {
            TimeRound(array, targets, shouldFind: true);
        }
    }

    // The fastest round is the one least disturbed by other programs.
    private static double Measure(int[] array, int[] targets, bool shouldFind)
    {
        TimeSpan fastest = TimeSpan.MaxValue;

        for (int round = 0; round < Rounds; round++)
        {
            TimeSpan elapsed = TimeRound(array, targets, shouldFind);

            if (elapsed < fastest)
            {
                fastest = elapsed;
            }
        }

        return fastest.TotalNanoseconds / targets.Length;
    }

    private static TimeSpan TimeRound(int[] array, int[] targets, bool shouldFind)
    {
        int found = 0;
        long start = Stopwatch.GetTimestamp();

        foreach (int target in targets)
        {
            if (BinarySearch.Search(array, target) != -1)
            {
                found++;
            }
        }

        TimeSpan elapsed = Stopwatch.GetElapsedTime(start);

        // Using the results also keeps the compiler from removing the searches.
        int expected = shouldFind ? targets.Length : 0;
        if (found != expected)
        {
            throw new InvalidOperationException($"Found {found} targets, expected {expected}.");
        }

        return elapsed;
    }

    // Only even numbers (0, 2, 4, ...), so every odd number is missing.
    private static int[] CreateSortedArray(int size)
    {
        int[] array = new int[size];

        for (int i = 0; i < size; i++)
        {
            array[i] = i * 2;
        }

        return array;
    }

    // Best case: the first middle is always the target.
    private static int[] CreateMiddleTargets(int[] array)
    {
        int[] targets = new int[SearchesPerRound];
        Array.Fill(targets, array[(array.Length - 1) / 2]);

        return targets;
    }

    private static int[] CreateExistingTargets(int[] array)
    {
        Random random = new(Seed);
        int[] targets = new int[SearchesPerRound];

        for (int i = 0; i < targets.Length; i++)
        {
            targets[i] = array[random.Next(array.Length)];
        }

        return targets;
    }

    // Worst case: the search only stops when nothing is left.
    private static int[] CreateMissingTargets(int[] array)
    {
        int[] targets = CreateExistingTargets(array);

        for (int i = 0; i < targets.Length; i++)
        {
            targets[i]++;
        }

        return targets;
    }
}
