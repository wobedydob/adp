using System;

namespace Adp.Hashing;

public class HashTable
{
    // djb2 hash algorithm by Daniel Bernstein
    private const int HASH_START = 5381;
    private const int HASH_MULTIPLIER = 33;

    private HashNode?[] table = new HashNode?[26];

    // turns a key into an index, the same key always gives the same index
    public int Hash(string key)
    {
        // uint: a large number starts again at 0 instead of becoming negative
        uint hash = HASH_START;

        foreach (char letter in key)
        {
            // multiply first, so the order of the letters counts
            hash = hash * HASH_MULTIPLIER + letter;
        }

        return (int)(hash % this.table.Length);
    }

    public void Put(string key, string value)
    {
        int index = this.Hash(key);
        HashNode? current = this.table[index];

        while (current != null)
        {
            // key already exists, replace the value
            if (current.Key == key)
            {
                current.Value = value;
                return;
            }

            current = current.Next;
        }

        this.table[index] = new HashNode(key, value, this.table[index]);
    }

    public string? Get(string key)
    {
        int index = this.Hash(key);
        HashNode? current = this.table[index];

        while (current != null)
        {
            // found the key
            if (current.Key == key)
            {
                return current.Value;
            }

            current = current.Next;
        }

        return null;
    }
}
