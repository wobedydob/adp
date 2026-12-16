using System;
using System.Collections.Generic;
using System.Linq;
using Adp.Graphs;

namespace Adp.Tests.Graphs;

public class GraphTests
{
    [Fact]
    public void AddVertexAddsAVertexWithoutEdges()
    {
        // Arrange
        Graph<string> graph = new();

        // Act
        graph.AddVertex("Arnhem");

        // Assert
        Assert.True(graph.ContainsVertex("Arnhem"));
        Assert.False(graph.ContainsVertex("Nijmegen"));
        Assert.Empty(graph.GetEdges("Arnhem"));
    }

    [Fact]
    public void AddVertexKeepsTheEdgesOfAnExistingVertex()
    {
        // Arrange
        Graph<string> graph = new();
        graph.AddEdge("Arnhem", "Nijmegen", 20);

        // Act
        graph.AddVertex("Arnhem");

        // Assert
        Assert.Single(graph.GetEdges("Arnhem"));
    }

    [Fact]
    public void AddEdgeStoresDestinationAndWeight()
    {
        // Arrange
        Graph<string> graph = new();

        // Act
        graph.AddEdge("Arnhem", "Nijmegen", 20);

        // Assert
        Edge<string> edge = Assert.Single(graph.GetEdges("Arnhem"));
        Assert.Equal("Nijmegen", edge.Destination);
        Assert.Equal(20, edge.Weight);
    }

    [Fact]
    public void AddEdgeAddsMissingVertices()
    {
        // Arrange
        Graph<string> graph = new();

        // Act
        graph.AddEdge("Arnhem", "Nijmegen", 20);

        // Assert
        Assert.True(graph.ContainsVertex("Arnhem"));
        Assert.True(graph.ContainsVertex("Nijmegen"));
    }

    [Fact]
    public void AddEdgeOnlyGoesOneWay()
    {
        // Arrange
        Graph<string> graph = new();

        // Act
        graph.AddEdge("Arnhem", "Nijmegen", 20);

        // Assert
        Assert.Empty(graph.GetEdges("Nijmegen"));
    }

    [Fact]
    public void AddEdgeRejectsANegativeWeight()
    {
        // Arrange
        Graph<string> graph = new();

        // Assert
        Assert.Throws<ArgumentOutOfRangeException>(() => graph.AddEdge("Arnhem", "Nijmegen", -1));
        Assert.False(graph.ContainsVertex("Arnhem")); // nothing is added halfway
        Assert.False(graph.ContainsVertex("Nijmegen"));
    }

    [Fact]
    public void GetEdgesReturnsEveryEdgeOfTheVertex()
    {
        // Arrange
        Graph<int> graph = new();
        graph.AddEdge(1, 2, 10);
        graph.AddEdge(1, 3, 20);
        graph.AddEdge(2, 3, 30); // belongs to another vertex
        graph.AddEdge(1, 2, 40); // second edge to the same vertex

        // Act
        List<Edge<int>> edges = graph.GetEdges(1);

        // Assert
        Assert.Equal([(2, 10), (3, 20), (2, 40)], edges.Select(edge => (edge.Destination, edge.Weight)));
    }

    [Fact]
    public void GetEdgesThrowsWhenTheVertexIsMissing()
    {
        // Arrange
        Graph<string> graph = new();
        graph.AddVertex("Arnhem");

        // Assert
        Assert.Throws<InvalidOperationException>(() => graph.GetEdges("Nijmegen"));
    }
}
