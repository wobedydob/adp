using System.Collections.Generic;
using Adp.Queues;

namespace Adp.Graphs;

// Big O (n = number of edges):
// best: O(n) every insert goes to the front of the queue
// worst: O(n^2) every insert walks through the whole queue
//
// Execution time from DijkstraBenchmark
// Dijkstra, microseconds to find the distance to every vertex
// fastest of 10 rounds, few: 3 edges per vertex, many: 30 edges per vertex
//    vertices      few edges     many edges
//         100            7.1           91.2
//       1,000          419.8        3,835.8
//      10,000       67,426.9      594,629.6
public static class Dijkstra
{
    private const int START_DISTANCE = 0;

    // returns the shortest distance from start to every vertex that can be reached
    public static Dictionary<T, int> ShortestDistances<T>(Graph<T> graph, T start) where T : notnull
    {
        Dictionary<T, int> distances = new();
        PriorityQueue<T> queue = new();

        distances[start] = START_DISTANCE;
        queue.Insert(start, START_DISTANCE);

        while (!queue.IsEmpty())
        {
            // get the current from queue and remove it
            T current = queue.DeleteMin();

            // IMPROVEMENT: a vertex can be in the queue twice, with an old and a shorter distance
            // remember which vertices are done, so the second time can be skipped

            foreach (Edge<T> edge in graph.GetEdges(current))
            {
                int distance = (distances[current] + edge.Weight);
                if (!distances.ContainsKey(edge.Destination) || distance < distances[edge.Destination])
                {
                    distances[edge.Destination] = distance;

                    // IMPROVEMENT: every insert walks through the queue, that is the slow part
                    // with a binary heap as queue an insert is O(log n) instead of O(n)
                    queue.Insert(edge.Destination, distance);
                }
            }
        }

        return distances;
    }
}
