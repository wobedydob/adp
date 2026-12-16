using System;
using System.Diagnostics;
using System.Linq;
using Adp.Graphs;

namespace Adp.Benchmarks.Graphs;

public static class GraphBenchmark
{
    private const int Rounds = 10;
    private const int Seed = 42;

    // Every size has to fit in this a whole number of times: small graphs are filled more often.
    private const int OperationsPerRound = 100_000;

    private static readonly int[] Sizes = [10, 100, 1_000, 10_000, 100_000];

    public static void Run()
    {
        WarmUp();

        Console.WriteLine("Graph, nanoseconds per operation");
        Console.WriteLine($"fastest of {Rounds} rounds, {OperationsPerRound:N0} operations per round");
        Console.WriteLine("add vertex: from empty to full, add edge: one for every vertex");
        Console.WriteLine();
        Console.WriteLine($"{"vertices",12}{"add vertex",12}{"add edge",12}{"contains",12}{"get edges",12}");

        foreach (int size in Sizes)
        {
            int[] destinations = CreateRandomVertices(size, size);
            int[] lookups = CreateRandomVertices(size, OperationsPerRound);
            Graph<int> graph = CreateGraphs(1, size)[0];
            AddEdges([graph], destinations);

            double addVertex = Measure(() => TimeAddVertex(size));
            double addEdge = Measure(() => TimeAddEdge(size, destinations));
            double contains = Measure(() => TimeContains(graph, lookups));
            double getEdges = Measure(() => TimeGetEdges(graph, lookups));

            Console.WriteLine($"{size,12:N0}{addVertex,12:F1}{addEdge,12:F1}{contains,12:F1}{getEdges,12:F1}");
        }
    }

    // .NET first runs a quick, unoptimized version of a method and replaces it while running.
    // Without a warm up, the first size would be measured on that slow version.
    private static void WarmUp()
    {
        const int size = 100;
        int[] destinations = CreateRandomVertices(size, size);
        int[] lookups = CreateRandomVertices(size, OperationsPerRound);
        Graph<int> graph = CreateGraphs(1, size)[0];
        AddEdges([graph], destinations);
        long start = Stopwatch.GetTimestamp();

        while (Stopwatch.GetElapsedTime(start) < TimeSpan.FromSeconds(1))
        {
            TimeAddVertex(size);
            TimeAddEdge(size, destinations);
            TimeContains(graph, lookups);
            TimeGetEdges(graph, lookups);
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

    private static TimeSpan TimeAddVertex(int size)
    {
        long start = Stopwatch.GetTimestamp();
        Graph<int>[] graphs = CreateGraphs(OperationsPerRound / size, size);
        TimeSpan elapsed = Stopwatch.GetElapsedTime(start);
        Check(graphs.Count(graph => graph.ContainsVertex(size - 1)), expected: graphs.Length);

        return elapsed;
    }

    private static TimeSpan TimeAddEdge(int size, int[] destinations)
    {
        Graph<int>[] graphs = CreateGraphs(OperationsPerRound / size, size);
        long start = Stopwatch.GetTimestamp();

        AddEdges(graphs, destinations);

        TimeSpan elapsed = Stopwatch.GetElapsedTime(start);
        Check(graphs.Sum(graph => graph.GetEdges(size - 1).Count), expected: graphs.Length);

        return elapsed;
    }

    private static TimeSpan TimeContains(Graph<int> graph, int[] vertices)
    {
        int found = 0;
        long start = Stopwatch.GetTimestamp();

        foreach (int vertex in vertices)
        {
            if (graph.ContainsVertex(vertex))
            {
                found++;
            }
        }

        TimeSpan elapsed = Stopwatch.GetElapsedTime(start);
        Check(found, expected: vertices.Length);

        return elapsed;
    }

    private static TimeSpan TimeGetEdges(Graph<int> graph, int[] vertices)
    {
        int edges = 0;
        long start = Stopwatch.GetTimestamp();

        foreach (int vertex in vertices)
        {
            edges += graph.GetEdges(vertex).Count; // every vertex has one edge
        }

        TimeSpan elapsed = Stopwatch.GetElapsedTime(start);
        Check(edges, expected: vertices.Length);

        return elapsed;
    }

    // Using the results also keeps the compiler from removing the calls.
    private static void Check(int count, int expected)
    {
        if (count != expected)
        {
            throw new InvalidOperationException($"Counted {count}, expected {expected}.");
        }
    }

    // Graphs with the vertices 0, 1, 2, ... and no edges.
    private static Graph<int>[] CreateGraphs(int count, int size)
    {
        Graph<int>[] graphs = new Graph<int>[count];

        for (int i = 0; i < graphs.Length; i++)
        {
            graphs[i] = new Graph<int>();

            for (int vertex = 0; vertex < size; vertex++)
            {
                graphs[i].AddVertex(vertex);
            }
        }

        return graphs;
    }

    private static void AddEdges(Graph<int>[] graphs, int[] destinations)
    {
        foreach (Graph<int> graph in graphs)
        {
            for (int vertex = 0; vertex < destinations.Length; vertex++)
            {
                graph.AddEdge(vertex, destinations[vertex], 1);
            }
        }
    }

    private static int[] CreateRandomVertices(int size, int count)
    {
        Random random = new(Seed);
        int[] vertices = new int[count];

        for (int i = 0; i < vertices.Length; i++)
        {
            vertices[i] = random.Next(size);
        }

        return vertices;
    }
}
