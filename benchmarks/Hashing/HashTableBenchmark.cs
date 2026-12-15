using System;
using System.Diagnostics;
using System.Linq;
using Adp.Hashing;

namespace Adp.Benchmarks.Hashing;

public static class HashTableBenchmark
{
    private const int Rounds = 10;
    private const int Seed = 42;

    // Every size has to fit in this a whole number of times: small tables are filled more often.
    private const int OperationsPerRound = 100_000;

    // Larger sizes take minutes: the table does not grow, so the chains become very long.
    private static readonly int[] Sizes = [10, 100, 1_000, 10_000];

    public static void Run()
    {
        RunFor("numbers (int)", number => number);
        Console.WriteLine();
        RunFor("text (string)", number => $"word{number:D8}");
    }

    // createKey turns a number into a key, a different number has to give a different key.
    private static void RunFor<TKey>(string name, Func<int, TKey> createKey) where TKey : notnull
    {
        WarmUp(createKey);

        Console.WriteLine($"Hash table with {name} as key, nanoseconds per operation");
        Console.WriteLine($"fastest of {Rounds} rounds, {OperationsPerRound:N0} operations per round");
        Console.WriteLine("put: from empty to full, remove: from full to empty");
        Console.WriteLine();
        Console.WriteLine(
            $"{"size",12}{"max chain",12}{"put",12}{"found",12}{"not found",12}{"remove",12}");

        foreach (int size in Sizes)
        {
            TKey[] keys = CreateKeys(size, createKey);
            TKey[] shuffledKeys = CreateShuffledKeys(size, createKey);
            TKey[] existingKeys = CreateExistingKeys(size, createKey);
            TKey[] missingKeys = CreateMissingKeys(size, createKey);
            HashTable<TKey, int> table = CreateFullTables(1, keys)[0];

            double put = Measure(() => TimePut(keys));
            double found = Measure(() => TimeGet(table, existingKeys, shouldFind: true));
            double notFound = Measure(() => TimeGet(table, missingKeys, shouldFind: false));
            double remove = Measure(() => TimeRemove(keys, shuffledKeys));

            // keys with the same index are in the same chain
            int maxChain = keys.GroupBy(table.Hash).Max(chain => chain.Count());

            Console.WriteLine(
                $"{size,12:N0}{maxChain,12:N0}{put,12:F1}{found,12:F1}{notFound,12:F1}{remove,12:F1}");
        }
    }

    // .NET first runs a quick, unoptimized version of a method and replaces it while running.
    // Without a warm up, the first size would be measured on that slow version.
    private static void WarmUp<TKey>(Func<int, TKey> createKey) where TKey : notnull
    {
        TKey[] keys = CreateKeys(100, createKey);
        TKey[] existingKeys = CreateExistingKeys(100, createKey);
        HashTable<TKey, int> table = CreateFullTables(1, keys)[0];
        long start = Stopwatch.GetTimestamp();

        while (Stopwatch.GetElapsedTime(start) < TimeSpan.FromSeconds(1))
        {
            TimePut(keys);
            TimeGet(table, existingKeys, shouldFind: true);
            TimeRemove(keys, keys);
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

    private static TimeSpan TimePut<TKey>(TKey[] keys) where TKey : notnull
    {
        HashTable<TKey, int>[] tables = CreateEmptyTables<TKey>(OperationsPerRound / keys.Length);
        long start = Stopwatch.GetTimestamp();

        Fill(tables, keys);

        return Stopwatch.GetElapsedTime(start);
    }

    private static TimeSpan TimeGet<TKey>(HashTable<TKey, int> table, TKey[] keys, bool shouldFind)
        where TKey : notnull
    {
        int found = 0;
        long start = Stopwatch.GetTimestamp();

        foreach (TKey key in keys)
        {
            // every stored value is 1, a missing key gives 0
            found += table.Get(key);
        }

        TimeSpan elapsed = Stopwatch.GetElapsedTime(start);

        // Using the results also keeps the compiler from removing the calls.
        int expected = shouldFind ? keys.Length : 0;
        if (found != expected)
        {
            throw new InvalidOperationException($"Found {found} keys, expected {expected}.");
        }

        return elapsed;
    }

    private static TimeSpan TimeRemove<TKey>(TKey[] keys, TKey[] keysToRemove) where TKey : notnull
    {
        HashTable<TKey, int>[] tables = CreateFullTables(OperationsPerRound / keys.Length, keys);
        long start = Stopwatch.GetTimestamp();

        foreach (HashTable<TKey, int> table in tables)
        {
            foreach (TKey key in keysToRemove)
            {
                table.Remove(key);
            }
        }

        TimeSpan elapsed = Stopwatch.GetElapsedTime(start);

        if (tables.Any(table => keys.Any(table.Contains)))
        {
            throw new InvalidOperationException("A table still contains a key after removing all of them.");
        }

        return elapsed;
    }

    private static HashTable<TKey, int>[] CreateEmptyTables<TKey>(int count) where TKey : notnull
    {
        HashTable<TKey, int>[] tables = new HashTable<TKey, int>[count];

        for (int i = 0; i < tables.Length; i++)
        {
            tables[i] = new HashTable<TKey, int>();
        }

        return tables;
    }

    private static HashTable<TKey, int>[] CreateFullTables<TKey>(int count, TKey[] keys) where TKey : notnull
    {
        HashTable<TKey, int>[] tables = CreateEmptyTables<TKey>(count);
        Fill(tables, keys);

        return tables;
    }

    private static void Fill<TKey>(HashTable<TKey, int>[] tables, TKey[] keys) where TKey : notnull
    {
        foreach (HashTable<TKey, int> table in tables)
        {
            foreach (TKey key in keys)
            {
                table.Put(key, 1);
            }
        }
    }

    // Only even numbers (0, 2, 4, ...), so every odd number is missing.
    private static TKey[] CreateKeys<TKey>(int size, Func<int, TKey> createKey)
    {
        TKey[] keys = new TKey[size];

        for (int i = 0; i < size; i++)
        {
            keys[i] = createKey(i * 2);
        }

        return keys;
    }

    // Keys to look up or remove are created again instead of taken from the table: comparing
    // a string with itself skips the real comparison, which would make the table look too fast.

    // Shuffled, because removing in the order of adding always finds the key at the end of a chain.
    private static TKey[] CreateShuffledKeys<TKey>(int size, Func<int, TKey> createKey)
    {
        TKey[] keys = CreateKeys(size, createKey);
        new Random(Seed).Shuffle(keys);

        return keys;
    }

    private static TKey[] CreateExistingKeys<TKey>(int size, Func<int, TKey> createKey)
    {
        Random random = new(Seed);
        TKey[] keys = new TKey[OperationsPerRound];

        for (int i = 0; i < keys.Length; i++)
        {
            keys[i] = createKey(random.Next(size) * 2);
        }

        return keys;
    }

    private static TKey[] CreateMissingKeys<TKey>(int size, Func<int, TKey> createKey)
    {
        return CreateExistingKeys(size, number => createKey(number + 1));
    }
}
