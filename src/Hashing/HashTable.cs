namespace Adp.Hashing;

// Big O:
// best: O(1) key is on top, or the only in its chain
// worst: O(n) key is not in the hash table, or is the last one
//
// Execution time from HashTableBenchmark
// Hash table with numbers(int) as key, nanoseconds per operation
// fastest of 10 rounds, 100,000 operations per round
// put: from empty to full, remove: from full to empty
//        size   max chain         put       found   not found      remove
//          10           1        24.2        24.4        19.3        23.2
//         100           5        33.1        40.9        43.7        32.9
//       1,000          41       238.5       112.4       185.9        83.9
//      10,000         388      1436.4      1062.9      2153.0       531.1
public class HashTable<TKey, TValue> where TKey : notnull
{
    // djb2 hash algorithm by Daniel Bernstein
    private const int HASH_START = 5381;
    private const int HASH_MULTIPLIER = 33;

    // IMPROVEMENT: the table always has 26 places, so with many keys the chains become long
    // let the table grow, and give every key a new index, so the chains stay short.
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
