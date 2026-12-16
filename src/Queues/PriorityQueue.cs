using System;

namespace Adp.Queues;

public class PriorityQueue<TValue>
{
    private PriorityNode<TValue>? first;

    // adds a value, the lowest priority number comes first
    public void Insert(TValue value, int priority)
    {
        PriorityNode<TValue> node = new PriorityNode<TValue>(priority, value, null);

        if (this.IsEmpty())
        {
            this.first = node;
            return;
        }

        PriorityNode<TValue>? current = this.first!;
        if (current.Priority > priority)
        {
            node.Next = current;
            this.first = node;
            return;
        }

        while (current.Next != null && current.Next.Priority <= priority)
        {
            current = current.Next;
        }

        node.Next = current.Next;
        current.Next = node;
    }

    // returns the first value, but keeps it in the queue
    public TValue FindMin()
    {
        if (!this.IsEmpty())
        {
            return this.first!.Value;
        }

        throw new InvalidOperationException("The queue is empty.");
    }

    // returns the first value and removes it from the queue
    public TValue DeleteMin()
    {
        if (!this.IsEmpty())
        {
            PriorityNode<TValue>? current = this.first!;
            TValue value = current.Value;
            this.first = current.Next;
            return value;
        }

        throw new InvalidOperationException("The queue is empty.");
    }

    public bool IsEmpty()
    {
        return this.first == null;
    }
}
