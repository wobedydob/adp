using System;
using System.Collections.Generic;
using Adp.Graphs;

namespace Adp.Tests.Graphs;

public class DijkstraTests
{
    [Fact]
    public void DistanceToStartIsZero()
    {
        // Arrange
        Graph<string> graph = new();
        graph.AddVertex("A");

        // Act
        Dictionary<string, int> distances = Dijkstra.ShortestDistances(graph, "A");

        // Assert
        Assert.Equal(new Dictionary<string, int> { ["A"] = 0 }, distances);
    }

    [Fact]
    public void TakesADetourWhenThatIsShorter()
    {
        // Arrange
        Graph<string> graph = new();
        graph.AddEdge("A", "B", 10); // direct, but longer than A -> C -> B
        graph.AddEdge("A", "C", 1);
        graph.AddEdge("C", "B", 2);
        graph.AddEdge("B", "D", 5); // has to use the improved distance to B

        // Act
        Dictionary<string, int> distances = Dijkstra.ShortestDistances(graph, "A");

        // Assert
        Assert.Equal(new Dictionary<string, int> { ["A"] = 0, ["B"] = 3, ["C"] = 1, ["D"] = 8 }, distances);
    }

    [Fact]
    public void TakesTheShortestOfSeveralEdgesToTheSameVertex()
    {
        // Arrange
        Graph<string> graph = new();
        graph.AddEdge("A", "B", 7);
        graph.AddEdge("A", "B", 3);
        graph.AddEdge("A", "B", 5);

        // Act
        Dictionary<string, int> distances = Dijkstra.ShortestDistances(graph, "A");

        // Assert
        Assert.Equal(3, distances["B"]);
    }

    [Fact]
    public void LeavesOutVerticesThatCannotBeReached()
    {
        // Arrange
        Graph<string> graph = new();
        graph.AddEdge("A", "B", 1);
        graph.AddEdge("C", "A", 1); // only leads to A, not away from it
        graph.AddVertex("D");

        // Act
        Dictionary<string, int> distances = Dijkstra.ShortestDistances(graph, "A");

        // Assert
        Assert.Equal(new Dictionary<string, int> { ["A"] = 0, ["B"] = 1 }, distances);
    }

    [Fact]
    public void StopsWhenTheGraphHasCycles()
    {
        // Arrange
        Graph<string> graph = new();
        graph.AddEdge("A", "A", 1); // to itself
        graph.AddEdge("A", "B", 2);
        graph.AddEdge("B", "C", 0); // a cycle without any distance
        graph.AddEdge("C", "B", 0);
        graph.AddEdge("C", "A", 4);

        // Act
        Dictionary<string, int> distances = Dijkstra.ShortestDistances(graph, "A");

        // Assert
        Assert.Equal(new Dictionary<string, int> { ["A"] = 0, ["B"] = 2, ["C"] = 2 }, distances);
    }

    [Fact]
    public void ThrowsWhenStartIsNotInTheGraph()
    {
        // Arrange
        Graph<string> graph = new();
        graph.AddVertex("A");

        // Assert
        Assert.Throws<InvalidOperationException>(() => Dijkstra.ShortestDistances(graph, "B"));
    }

    [Theory]
    [InlineData(1)]
    [InlineData(2)]
    [InlineData(3)]
    public void FindsTheSameDistancesAsASimplerAlgorithm(int seed)
    {
        // Arrange
        const int vertexCount = 50;
        const int edgeCount = 150;
        Random random = new(seed);
        Graph<int> graph = new();
        List<(int From, int To, int Weight)> edges = [];
        graph.AddVertex(0);

        for (int i = 0; i < edgeCount; i++)
        {
            (int From, int To, int Weight) edge = (random.Next(vertexCount), random.Next(vertexCount), random.Next(100));
            edges.Add(edge);
            graph.AddEdge(edge.From, edge.To, edge.Weight);
        }

        // Act
        Dictionary<int, int> distances = Dijkstra.ShortestDistances(graph, 0);

        // Assert
        Assert.Equal(TryEveryEdgeUntilNothingChanges(edges, 0), distances);
    }

    // Bellman-Ford: slower than Dijkstra, but without a queue, so it cannot make the same mistake.
    private static Dictionary<int, int> TryEveryEdgeUntilNothingChanges(
        List<(int From, int To, int Weight)> edges, int start)
    {
        Dictionary<int, int> distances = new() { [start] = 0 };
        bool changed = true;

        while (changed)
        {
            changed = false;

            foreach ((int from, int to, int weight) in edges)
            {
                if (distances.TryGetValue(from, out int distance)
                    && (!distances.TryGetValue(to, out int known) || distance + weight < known))
                {
                    distances[to] = distance + weight;
                    changed = true;
                }
            }
        }

        return distances;
    }
}
