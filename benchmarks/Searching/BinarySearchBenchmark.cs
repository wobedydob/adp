using System;
using System.Diagnostics;
using System.Numerics;
using Adp.Searching;

namespace Adp.Benchmarks.Searching;

public static class BinarySearchBenchmark
{
    private const int Rounds = 10;
    private const int Seed = 42;

    private static readonly int[] Sizes = [1_000, 10_000, 100_000, 1_000_000, 10_000_000];

    public static void Run()
    {
        RunFor("numbers (int)", searchesPerRound: 1_000_000, number => number);
        Console.WriteLine();

        // Comparing text is much slower, so fewer searches are enough for a stable result.
        // The leading zeros keep the alphabetical order equal to the numerical order.
        RunFor("text (string)", searchesPerRound: 100_000, number => $"word{number:D8}");
    }

    // createValue turns a number into a value to search for, and has to keep the order.
    private static void RunFor<T>(string name, int searchesPerRound, Func<int, T> createValue)
        where T : IComparable<T>
    {
        WarmUp(createValue);

        Console.WriteLine($"Binary search with {name}, nanoseconds per search");
        Console.WriteLine($"fastest of {Rounds} rounds, {searchesPerRound:N0} searches per round");
        Console.WriteLine();
        Console.WriteLine($"{"size",12}{"max steps",12}{"best case",12}{"found",12}{"not found",12}");

        foreach (int size in Sizes)
        {
            T[] array = CreateSortedArray(size, createValue);

            double bestCase = Measure(array, CreateMiddleTargets(size, searchesPerRound, createValue), shouldFind: true);
            double found = Measure(array, CreateExistingTargets(size, searchesPerRound, createValue), shouldFind: true);
            double notFound = Measure(array, CreateMissingTargets(size, searchesPerRound, createValue), shouldFind: false);

            // every step halves the array, so this is log2(size) rounded down, plus one
            int maxSteps = BitOperations.Log2((uint)size) + 1;

            Console.WriteLine($"{size,12:N0}{maxSteps,12}{bestCase,12:F1}{found,12:F1}{notFound,12:F1}");
        }
    }

    // .NET first runs a quick, unoptimized version of a method and replaces it while running.
    // Without a warm up, the first size would be measured on that slow version.
    private static void WarmUp<T>(Func<int, T> createValue) where T : IComparable<T>
    {
        T[] array = CreateSortedArray(1_000, createValue);
        T[] targets = CreateExistingTargets(1_000, 1_000, createValue);
        long start = Stopwatch.GetTimestamp();

        while (Stopwatch.GetElapsedTime(start) < TimeSpan.FromSeconds(1))
        {
            TimeRound(array, targets, shouldFind: true);
        }
    }

    // The fastest round is the one least disturbed by other programs.
    private static double Measure<T>(T[] array, T[] targets, bool shouldFind) where T : IComparable<T>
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

    private static TimeSpan TimeRound<T>(T[] array, T[] targets, bool shouldFind) where T : IComparable<T>
    {
        int found = 0;
        long start = Stopwatch.GetTimestamp();

        foreach (T target in targets)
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
    private static T[] CreateSortedArray<T>(int size, Func<int, T> createValue)
    {
        T[] array = new T[size];

        for (int i = 0; i < size; i++)
        {
            array[i] = createValue(i * 2);
        }

        return array;
    }

    // Targets are created again instead of taken from the array: comparing a string with
    // itself skips the real comparison, which would make the search look too fast.

    // Best case: the first middle is always the target.
    private static T[] CreateMiddleTargets<T>(int size, int count, Func<int, T> createValue)
    {
        int middle = (size - 1) / 2;
        T[] targets = new T[count];
        Array.Fill(targets, createValue(middle * 2));

        return targets;
    }

    private static T[] CreateExistingTargets<T>(int size, int count, Func<int, T> createValue)
    {
        Random random = new(Seed);
        T[] targets = new T[count];

        for (int i = 0; i < targets.Length; i++)
        {
            targets[i] = createValue(random.Next(size) * 2);
        }

        return targets;
    }

    // Worst case: the search only stops when nothing is left.
    private static T[] CreateMissingTargets<T>(int size, int count, Func<int, T> createValue)
    {
        return CreateExistingTargets(size, count, number => createValue(number + 1));
    }
}
