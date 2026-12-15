namespace Adp.Hashing;

public class HashNode<TKey, TValue>
{
    public TKey Key { get; }
    public TValue Value { get; set; }
    public HashNode<TKey, TValue>? Next { get; set; }

    public HashNode(TKey key, TValue value, HashNode<TKey, TValue>? next)
    {
        this.Key = key;
        this.Value = value;
        this.Next = next;
    }
}
