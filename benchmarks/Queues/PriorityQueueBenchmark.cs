using System;
using System.Diagnostics;
using System.Linq;
using Adp.Queues;

namespace Adp.Benchmarks.Queues;

public static class PriorityQueueBenchmark
{
    private const int Rounds = 10;
    private const int Seed = 42;

    // Every size has to fit in this a whole number of times: small queues are filled more often.
    private const int OperationsPerRound = 100_000;

    private static readonly int[] Sizes = [10, 100, 1_000, 10_000];

    // Only one table: the type of the value does not matter, because only priorities are compared.
    public static void Run()
    {
        WarmUp();

        Console.WriteLine("Priority queue, nanoseconds per operation");
        Console.WriteLine($"fastest of {Rounds} rounds, {OperationsPerRound:N0} operations per round");
        Console.WriteLine("insert: from empty to full, delete min: from full to empty");
        Console.WriteLine();
        Console.WriteLine(
            $"{"size",12}{"insert best",15}{"insert random",15}{"insert worst",15}{"find min",12}{"delete min",12}");

        foreach (int size in Sizes)
        {
            int[] ascending = Enumerable.Range(1, size).ToArray();
            int[] descending = ascending.Reverse().ToArray();
            int[] shuffled = ascending.ToArray();
            new Random(Seed).Shuffle(shuffled);

            double insertBest = Measure(() => TimeInsert(descending));
            double insertRandom = Measure(() => TimeInsert(shuffled));
            double insertWorst = Measure(() => TimeInsert(ascending));
            double findMin = Measure(() => TimeFindMin(size));
            double deleteMin = Measure(() => TimeDeleteMin(size));

            Console.WriteLine(
                $"{size,12:N0}{insertBest,15:F1}{insertRandom,15:F1}{insertWorst,15:F1}{findMin,12:F1}{deleteMin,12:F1}");
        }
    }

    // .NET first runs a quick, unoptimized version of a method and replaces it while running.
    // Without a warm up, the first size would be measured on that slow version.
    private static void WarmUp()
    {
        int[] priorities = Enumerable.Range(1, 100).ToArray();
        new Random(Seed).Shuffle(priorities);
        long start = Stopwatch.GetTimestamp();

        while (Stopwatch.GetElapsedTime(start) < TimeSpan.FromSeconds(1))
        {
            TimeInsert(priorities);
            TimeFindMin(priorities.Length);
            TimeDeleteMin(priorities.Length);
        }
    }

    // The fastest round is the one least disturbed by other programs.
    private static double Measure(Func<TimeSpan> timeRound)
    {
        TimeSpan fastest = TimeSpan.MaxValue;

        for (int round = 0; round < Rounds; round++)
        {
            TimeSpan elapsed = timeRound();

            if (elapsed < fastest)
            {
                fastest = elapsed;
            }
        }

        return fastest.TotalNanoseconds / OperationsPerRound;
    }

    private static TimeSpan TimeInsert(int[] priorities)
    {
        PriorityQueue<int>[] queues = CreateEmptyQueues(OperationsPerRound / priorities.Length);
        long start = Stopwatch.GetTimestamp();

        Fill(queues, priorities);

        TimeSpan elapsed = Stopwatch.GetElapsedTime(start);
        Check(queues.Sum(queue => (long)queue.FindMin()), expected: queues.Length);

        return elapsed;
    }

    private static TimeSpan TimeFindMin(int size)
    {
        PriorityQueue<int>[] queues = CreateFullQueues(size);
        long sum = 0;
        long start = Stopwatch.GetTimestamp();

        // A different queue every time, otherwise the compiler could reuse the previous answer.
        for (int i = 0; i < size; i++)
        {
            foreach (PriorityQueue<int> queue in queues)
            {
                sum += queue.FindMin();
            }
        }

        TimeSpan elapsed = Stopwatch.GetElapsedTime(start);
        Check(sum, expected: OperationsPerRound);

        return elapsed;
    }

    private static TimeSpan TimeDeleteMin(int size)
    {
        PriorityQueue<int>[] queues = CreateFullQueues(size);
        long sum = 0;
        long start = Stopwatch.GetTimestamp();

        foreach (PriorityQueue<int> queue in queues)
        {
            for (int i = 0; i < size; i++)
            {
                sum += queue.DeleteMin();
            }
        }

        TimeSpan elapsed = Stopwatch.GetElapsedTime(start);
        Check(sum, expected: queues.Length * (size * (size + 1L) / 2)); // 1 + 2 + ... + size

        return elapsed;
    }

    // Using the results also keeps the compiler from removing the calls.
    private static void Check(long sum, long expected)
    {
        if (sum != expected)
        {
            throw new InvalidOperationException($"The sum of the values is {sum}, expected {expected}.");
        }
    }

    private static PriorityQueue<int>[] CreateEmptyQueues(int count)
    {
        PriorityQueue<int>[] queues = new PriorityQueue<int>[count];

        for (int i = 0; i < queues.Length; i++)
        {
            queues[i] = new PriorityQueue<int>();
        }

        return queues;
    }

    // Filled from the highest to the lowest priority number, because that is the fastest order.
    private static PriorityQueue<int>[] CreateFullQueues(int size)
    {
        PriorityQueue<int>[] queues = CreateEmptyQueues(OperationsPerRound / size);
        Fill(queues, Enumerable.Range(1, size).Reverse().ToArray());

        return queues;
    }

    // The value is the same number as the priority, so the lowest value is always 1.
    private static void Fill(PriorityQueue<int>[] queues, int[] priorities)
    {
        foreach (PriorityQueue<int> queue in queues)
        {
            foreach (int priority in priorities)
            {
                queue.Insert(priority, priority);
            }
        }
    }
}
