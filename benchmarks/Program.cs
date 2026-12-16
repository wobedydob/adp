using System;
using System.Linq;
using Adp.Benchmarks.Graphs;
using Adp.Benchmarks.Hashing;
using Adp.Benchmarks.Queues;
using Adp.Benchmarks.Searching;
using Adp.Graphs;
using Adp.Hashing;
using Adp.Queues;
using Adp.Searching;

if (args.Length == 0)
{
    BinarySearchBenchmark.Run();
    Console.WriteLine();
    HashTableBenchmark.Run();
    Console.WriteLine();
    PriorityQueueBenchmark.Run();
    Console.WriteLine();
    GraphBenchmark.Run();
    Console.WriteLine();
    DijkstraBenchmark.Run();
    return;
}

// Only "search": run just the benchmark of binary search.
if (args is ["search"])
{
    BinarySearchBenchmark.Run();
    return;
}

// Only "hash", without keys: run just the benchmark of the hash table.
if (args is ["hash"])
{
    HashTableBenchmark.Run();
    return;
}

if (args[0] == "hash")
{
    HashTable<string, string> table = new();

    // Each item is a key, or a key and a value: "Anna" or "Anna=06-11111111".
    foreach (string item in args[1].Split(','))
    {
        string[] pair = item.Split('=');
        Console.WriteLine($"{pair[0]} -> index {table.Hash(pair[0])}");

        if (pair.Length == 2)
        {
            table.Put(pair[0], pair[1]);
        }
    }

    // After that, "Anna" looks up a key and "-Anna" removes it.
    foreach (string key in args[2..])
    {
        if (key.StartsWith('-'))
        {
            table.Remove(key[1..]);
            Console.WriteLine($"remove {key[1..]}");
        }
        else
        {
            Console.WriteLine($"get {key}: {table.Get(key) ?? "not found"}");
        }
    }

    return;
}

// Only "queue", without values: run just the benchmark of the priority queue.
if (args is ["queue"])
{
    PriorityQueueBenchmark.Run();
    return;
}

if (args[0] == "queue")
{
    PriorityQueue<string> queue = new();
    string[] people = args[1].Split(',');

    // Each item is a value and a priority: "Anna=1".
    foreach (string item in people)
    {
        string[] pair = item.Split('=');
        queue.Insert(pair[0], int.Parse(pair[1]));
        Console.WriteLine($"insert {pair[0]} ({pair[1]}), first is now {queue.FindMin()}");
    }

    foreach (string _ in people)
    {
        Console.WriteLine($"delete min: {queue.DeleteMin()}");
    }

    return;
}

// Only "graph": run just the benchmark of the graph.
if (args is ["graph"])
{
    GraphBenchmark.Run();
    return;
}

// Only "dijkstra", without roads: run just the benchmark of Dijkstra.
if (args is ["dijkstra"])
{
    DijkstraBenchmark.Run();
    return;
}

if (args[0] == "dijkstra")
{
    Graph<string> graph = new();
    string start = args[2];

    // Each item is a road that goes both ways, with its length: "Arnhem-Nijmegen=20".
    foreach (string item in args[1].Split(','))
    {
        string[] road = item.Split('=');
        string[] cities = road[0].Split('-');
        graph.AddEdge(cities[0], cities[1], int.Parse(road[1]));
        graph.AddEdge(cities[1], cities[0], int.Parse(road[1]));
    }

    foreach ((string city, int distance) in Dijkstra.ShortestDistances(graph, start))
    {
        string roads = string.Join(", ", graph.GetEdges(city).Select(edge => $"{edge.Destination} {edge.Weight}"));
        Console.WriteLine($"{start} -> {city}: {distance}".PadRight(30) + $"roads: {roads}");
    }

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
