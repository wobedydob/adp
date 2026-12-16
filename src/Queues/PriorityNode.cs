namespace Adp.Queues;

public class PriorityNode<T>
{
    public int Priority { get; set; }
    public T Value { get; set; }
    public PriorityNode<T>? Next { get; set; }

    public PriorityNode(int priority, T value, PriorityNode<T>? next)
    {
        this.Priority = priority;
        this.Value = value;
        this.Next = next;
    }
}
