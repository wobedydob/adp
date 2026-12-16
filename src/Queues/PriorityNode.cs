namespace Adp.Queues;

public class PriorityNode<TValue>
{
    public int Priority { get; set; }
    public TValue Value { get; set; }
    public PriorityNode<TValue>? Next { get; set; }

    public PriorityNode(int priority, TValue value, PriorityNode<TValue>? next)
    {
        this.Priority = priority;
        this.Value = value;
        this.Next = next;
    }
}
