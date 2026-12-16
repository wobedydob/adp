using System;
using System.Diagnostics;
using Adp.Graphs;

namespace Adp.Benchmarks.Graphs;

public static class DijkstraBenchmark
{
    private const int Rounds = 10;
    private const int Seed = 42;
    private const int MaxWeight = 100;
    private const int FewEdges = 3;
    private const int ManyEdges = 30;

    // Every size has to fit in this a whole number of times: small graphs are searched more often.
    private const int VerticesPerRound = 10_000;

    private static readonly int[] Sizes = [100, 1_000, 10_000];

    public static void Run()
    {
        WarmUp();

        Console.WriteLine("Dijkstra, microseconds to find the distance to every vertex");
        Console.WriteLine($"fastest of {Rounds} rounds, few: {FewEdges} edges per vertex, many: {ManyEdges} edges per vertex");
        Console.WriteLine();
        Console.WriteLine($"{"vertices",12}{"few edges",15}{"many edges",15}");

        foreach (int size in Sizes)
        {
            double few = Measure(CreateGraph(size, FewEdges), size);
            double many = Measure(CreateGraph(size, ManyEdges), size);

            Console.WriteLine($"{size,12:N0}{few,15:N1}{many,15:N1}");
        }
    }

    // .NET first runs a quick, unoptimized version of a method and replaces it while running.
    // Without a warm up, the first size would be measured on that slow version.
    private static void WarmUp()
    {
        Graph<int> graph = CreateGraph(100, FewEdges);
        long start = Stopwatch.GetTimestamp();

        while (Stopwatch.GetElapsedTime(start) < TimeSpan.FromSeconds(1))
        {
            TimeRound(graph, 100, searches: 1);
        }
    }

    // The fastest round is the one least disturbed by other programs.
    private static double Measure(Graph<int> graph, int size)
    {
        int searches = VerticesPerRound / size;
        TimeSpan fastest = TimeSpan.MaxValue;

        for (int round = 0; round < Rounds; round++)
        {
            TimeSpan elapsed = TimeRound(graph, size, searches);

            if (elapsed < fastest)
            {
                fastest = elapsed;
            }
        }

        return fastest.TotalMicroseconds / searches;
    }

    private static TimeSpan TimeRound(Graph<int> graph, int size, int searches)
    {
        int reached = 0;
        long start = Stopwatch.GetTimestamp();

        for (int i = 0; i < searches; i++)
        {
            reached += Dijkstra.ShortestDistances(graph, 0).Count;
        }

        TimeSpan elapsed = Stopwatch.GetElapsedTime(start);

        // Using the results also keeps the compiler from removing the searches.
        if (reached != size * searches)
        {
            throw new InvalidOperationException($"Reached {reached} vertices, expected {size * searches}.");
        }

        return elapsed;
    }

    private static Graph<int> CreateGraph(int size, int edgesPerVertex)
    {
        Random random = new(Seed);
        Graph<int> graph = new();

        for (int vertex = 0; vertex < size; vertex++)
        {
            // one edge to the next vertex, so every vertex can be reached
            graph.AddEdge(vertex, (vertex + 1) % size, random.Next(1, MaxWeight + 1));

            for (int i = 1; i < edgesPerVertex; i++)
            {
                graph.AddEdge(vertex, random.Next(size), random.Next(1, MaxWeight + 1));
            }
        }

        return graph;
    }
}
