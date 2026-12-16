using System;

namespace Adp.Queues;

// Big O:
// best: O(1) newest comes first in the queue
// worst: O(n) newest is the last one in the queue
// FindMin and DeleteMin: always O(1), the lowest is always first
//
// Execution time from PriorityQueueBenchmark
// Priority queue, nanoseconds per operation
// fastest of 10 rounds, 100,000 operations per round
// insert: from empty to full, delete min: from full to empty
//        size    insert best  insert random   insert worst    find min  delete min
//          10            6.1            6.3            5.9         1.3         1.8
//         100            4.2           28.1           57.4         0.8         1.7
//       1,000            4.2          300.2          591.4         0.4         1.4
//      10,000            4.3         8806.0         6209.0         0.5         1.8
public class PriorityQueue<TValue>
{
    private PriorityNode<TValue>? first;

    // IMPROVEMENT: also remember the last node, so a value that goes to the back
    // can be added directly, without walking through the whole queue
    // private PriorityNode<TValue>? last;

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
