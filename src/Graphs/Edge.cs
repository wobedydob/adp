namespace Adp.Graphs;

public class Edge<T>
{
    public T Destination { get; set; }
    public int Weight { get; set; }

    public Edge(T destination, int weight)
    {
        this.Destination = destination;
        this.Weight = weight;
    }
}
