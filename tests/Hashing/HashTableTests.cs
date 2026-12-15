using System.Collections.Generic;
using Adp.Hashing;

namespace Adp.Tests.Hashing;

public class HashTableTests
{
    [Fact]
    public void ReturnsValueOfKey()
    {
        // Arrange
        HashTable<string, string> table = new();
        table.Put("Anna", "06-11111111");
        table.Put("Bob", "06-22222222");

        // Act
        string? value = table.Get("Anna");

        // Assert
        Assert.Equal("06-11111111", value);
    }

    [Fact]
    public void ReturnsNullWhenKeyIsMissing()
    {
        // Arrange
        HashTable<string, string> table = new();
        table.Put("Anna", "06-11111111");

        // Act
        string? value = table.Get("Bob");

        // Assert
        Assert.Null(value);
    }

    [Fact]
    public void ContainsTellsStoredZeroFromMissingKey()
    {
        // Arrange
        HashTable<string, int> table = new();
        table.Put("stored", 0);

        // Act
        int stored = table.Get("stored");
        int missing = table.Get("missing");

        // Assert
        Assert.Equal(stored, missing); // Get gives 0 for both, only Contains knows
        Assert.True(table.Contains("stored"));
        Assert.False(table.Contains("missing"));
    }

    [Fact]
    public void PutReplacesValueOfExistingKey()
    {
        // Arrange
        HashTable<string, string> table = new();
        table.Put("Anna", "old");

        // Act
        table.Put("Anna", "new");

        // Assert
        Assert.Equal("new", table.Get("Anna"));

        // the old value is replaced, not hidden behind the new one
        table.Remove("Anna");
        Assert.False(table.Contains("Anna"));
    }

    [Fact]
    public void RemoveOnlyRemovesTheGivenKey()
    {
        // Arrange
        HashTable<string, string> table = new();
        table.Put("Anna", "06-11111111");
        table.Put("Bob", "06-22222222");

        // Act
        table.Remove("Anna");

        // Assert
        Assert.False(table.Contains("Anna"));
        Assert.Null(table.Get("Anna"));
        Assert.Equal("06-22222222", table.Get("Bob"));
    }

    [Fact]
    public void RemoveIgnoresMissingKey()
    {
        // Arrange
        HashTable<string, int> table = new();
        List<string> keys = CreateCollidingKeys(table, 2);
        table.Put(keys[0], 1);

        // Act
        table.Remove(keys[1]); // same chain, but never added

        // Assert
        Assert.Equal(1, table.Get(keys[0]));
    }

    [Fact]
    public void KeepsKeysWithTheSameIndexApart()
    {
        // Arrange
        HashTable<string, int> table = new();
        List<string> keys = CreateCollidingKeys(table, 4);
        table.Put(keys[0], 10);
        table.Put(keys[1], 11);
        table.Put(keys[2], 12);

        // Act
        table.Put(keys[1], 99); // replace a value in the middle of the chain

        // Assert
        Assert.Equal(10, table.Get(keys[0]));
        Assert.Equal(99, table.Get(keys[1]));
        Assert.Equal(12, table.Get(keys[2]));
        Assert.False(table.Contains(keys[3])); // same index, but never added
    }

    [Theory]
    [InlineData(0)] // last in the chain, because Put adds to the front
    [InlineData(1)] // middle of the chain
    [InlineData(2)] // first in the chain
    public void RemoveKeepsTheRestOfTheChain(int removed)
    {
        // Arrange
        HashTable<string, int> table = new();
        List<string> keys = CreateCollidingKeys(table, 3);
        for (int i = 0; i < keys.Count; i++)
        {
            table.Put(keys[i], i);
        }

        // Act
        table.Remove(keys[removed]);

        // Assert
        for (int i = 0; i < keys.Count; i++)
        {
            Assert.Equal(i != removed, table.Contains(keys[i]));
        }
    }

    [Fact]
    public void WorksWithNumbersAsKeys()
    {
        // Arrange
        HashTable<int, string> table = new();
        table.Put(-5, "negative");
        table.Put(0, "zero");
        table.Put(42, "positive");

        // Assert
        Assert.Equal("negative", table.Get(-5));
        Assert.Equal("zero", table.Get(0));
        Assert.Equal("positive", table.Get(42));
        Assert.Null(table.Get(5));
    }

    [Fact]
    public void FindsEveryKeyWhenThereAreManyMoreKeysThanIndexes()
    {
        // Arrange
        HashTable<int, int> table = new();
        for (int key = 0; key < 1_000; key++)
        {
            table.Put(key, key * 2);
        }

        // Act
        for (int key = 0; key < 1_000; key += 2)
        {
            table.Remove(key);
        }

        // Assert
        for (int key = 0; key < 1_000; key++)
        {
            bool isOdd = key % 2 == 1;
            Assert.Equal(isOdd, table.Contains(key));
            Assert.Equal(isOdd ? key * 2 : 0, table.Get(key));
        }
    }

    [Fact]
    public void HashCountsTheOrderOfTheLetters()
    {
        // Arrange
        HashTable<string, int> table = new();

        // Act
        int index = table.Hash("ab");

        // Assert
        Assert.Equal(index, table.Hash("ab"));
        Assert.NotEqual(index, table.Hash("ba"));
    }

    [Fact]
    public void HashIsNeverNegative()
    {
        // Arrange
        HashTable<string, int> table = new();

        // the hash of a long key no longer fits in a number and starts again at 0
        for (int length = 0; length <= 100; length++)
        {
            // Act
            int index = table.Hash(new string('z', length));

            // Assert
            Assert.True(index >= 0, $"index {index} for length {length}");
        }
    }

    // Looks for keys that end up at the same index, so in the same chain.
    private static List<string> CreateCollidingKeys(HashTable<string, int> table, int count)
    {
        List<string> keys = ["key0"];

        for (int i = 1; keys.Count < count; i++)
        {
            if (table.Hash($"key{i}") == table.Hash(keys[0]))
            {
                keys.Add($"key{i}");
            }
        }

        return keys;
    }
}
