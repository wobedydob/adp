using System;
using System.Collections.Generic;

namespace Adp.Graphs;

public class Graph<T> where T : notnull
{
    private Dictionary<T, List<Edge<T>>> vertices = new();

    // adds a vertex without edges
    public void AddVertex(T vertex)
    {
        if (!this.ContainsVertex(vertex))
        {
            this.vertices[vertex] = new List<Edge<T>>();
        }
    }

    // adds an edge between two vertices, the weight is the distance
    public void AddEdge(T from, T to, int weight)
    {
        if (weight < 0)
        {
            throw new ArgumentOutOfRangeException(nameof(weight), "A weight can not be negative.");
        }

        this.AddVertex(from);
        this.AddVertex(to);
        Edge<T> edge = new Edge<T>(to, weight);
        this.vertices[from].Add(edge);
    }

    public List<Edge<T>> GetEdges(T vertex)
    {
        if (!this.ContainsVertex(vertex))
        {
            throw new InvalidOperationException("Vertex does not exist in vertices.");
        }

        return this.vertices[vertex];
    }

    public bool ContainsVertex(T vertex)
    {
        return this.vertices.ContainsKey(vertex);
    }
}
