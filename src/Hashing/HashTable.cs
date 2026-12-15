namespace Adp.Hashing;

public class HashTable<TKey, TValue> where TKey : notnull
{
    // djb2 hash algorithm by Daniel Bernstein
    private const int HASH_START = 5381;
    private const int HASH_MULTIPLIER = 33;

    private HashNode<TKey, TValue>?[] table = new HashNode<TKey, TValue>?[26];

    // turns a key into an index, the same key always gives the same index
    public int Hash(TKey key)
    {
        // uint: a large number starts again at 0 instead of becoming negative
        uint hash = HASH_START;

        foreach (char letter in $"{key}")
        {
            // multiply first, so the order of the letters counts
            hash = hash * HASH_MULTIPLIER + letter;
        }

        return (int)(hash % this.table.Length);
    }

    public void Put(TKey key, TValue value)
    {
        int index = this.Hash(key);
        HashNode<TKey, TValue>? current = this.table[index];

        while (current != null)
        {
            // key already exists, replace the value
            if (current.Key.Equals(key))
            {
                current.Value = value;
                return;
            }

            current = current.Next;
        }

        this.table[index] = new HashNode<TKey, TValue>(key, value, this.table[index]);
    }

    public TValue? Get(TKey key)
    {
        int index = this.Hash(key);
        HashNode<TKey, TValue>? current = this.table[index];

        while (current != null)
        {
            if (current.Key.Equals(key))
            {
                return current.Value;
            }

            current = current.Next;
        }

        return default;
    }

    public bool Contains(TKey key)
    {
        int index = this.Hash(key);
        HashNode<TKey, TValue>? current = this.table[index];

        while (current != null)
        {
            if (current.Key.Equals(key))
            {
                return true;
            }

            current = current.Next;
        }

        return false;
    }

    public void Remove(TKey key)
    {
        int index = this.Hash(key);

        // previous is always one step behind current
        HashNode<TKey, TValue>? previous = null;
        HashNode<TKey, TValue>? current = this.table[index];

        while (current != null)
        {
            if (current.Key.Equals(key))
            {
                // first in the chain, table points to the next one
                if (previous == null)
                {
                    this.table[index] = current.Next;
                }
                // not the first, previous skips current
                else
                {
                    previous.Next = current.Next;
                }

                return;
            }

            previous = current;
            current = current.Next;
        }

        return;
    }
}
