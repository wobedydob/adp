using System;
using System.Collections.Generic;

namespace Adp.Graphs;

// Big O:
// best: O(1): vertex is found directly
// worst: O(n): all vertices are coincidentally in the same place in the dictionary
//
// Execution time from GraphBenchmark
// Graph, nanoseconds per operation
// fastest of 10 rounds, 100,000 operations per round
// add vertex: from empty to full, add edge: one for every vertex
//    vertices  add vertex    add edge    contains   get edges
//          10        31.5        25.0         1.9         3.4
//         100        17.9        24.9         1.8         3.5
//       1,000        19.3        27.3         1.8         3.9
//      10,000        30.7        27.9         2.2         4.8
//     100,000        18.4        31.0         4.9        10.6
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
