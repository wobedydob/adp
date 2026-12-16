using System.Collections.Generic;
using Adp.Queues;

namespace Adp.Graphs;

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

            foreach (Edge<T> edge in graph.GetEdges(current))
            {
                int distance = (distances[current] + edge.Weight);
                if (!distances.ContainsKey(edge.Destination) || distance < distances[edge.Destination])
                {
                    distances[edge.Destination] = distance;
                    queue.Insert(edge.Destination, distance);
                }
            }
        }

        return distances;
    }
}
