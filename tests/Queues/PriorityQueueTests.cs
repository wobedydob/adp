using System;
using System.Collections.Generic;
using System.Linq;
using Adp.Queues;

namespace Adp.Tests.Queues;

public class PriorityQueueTests
{
    [Theory]
    [InlineData(new[] { 1, 2, 3, 4 })] // every value goes to the back
    [InlineData(new[] { 4, 3, 2, 1 })] // every value goes to the front
    [InlineData(new[] { 3, 1, 4, 2 })] // front, middle and back
    [InlineData(new[] { int.MaxValue, int.MinValue, 0, -5 })] // the largest possible difference
    public void DeleteMinReturnsLowestPriorityFirst(int[] priorities)
    {
        // Arrange
        PriorityQueue<int> queue = new();
        foreach (int priority in priorities)
        {
            queue.Insert(priority, priority);
        }

        // Act
        List<int> values = DeleteAll(queue, priorities.Length);

        // Assert
        Assert.Equal(priorities.Order(), values);
    }

    [Fact]
    public void SamePriorityKeepsTheOrderOfInserting()
    {
        // Arrange
        PriorityQueue<string> queue = new();
        queue.Insert("Anna", 2);
        queue.Insert("Bob", 2);
        queue.Insert("Chris", 1);
        queue.Insert("Dana", 3);
        queue.Insert("Eva", 2);
        queue.Insert("Finn", 1);
        queue.Insert("Gijs", 3);

        // Act
        List<string> values = DeleteAll(queue, 7);

        // Assert
        Assert.Equal(["Chris", "Finn", "Anna", "Bob", "Eva", "Dana", "Gijs"], values);
    }

    [Fact]
    public void FindMinKeepsTheValueInTheQueue()
    {
        // Arrange
        PriorityQueue<string> queue = new();
        queue.Insert("Anna", 2);
        queue.Insert("Bob", 1);

        // Act
        string first = queue.FindMin();
        string second = queue.FindMin();

        // Assert
        Assert.Equal("Bob", first);
        Assert.Equal("Bob", second);
        Assert.Equal("Bob", queue.DeleteMin());
    }

    [Fact]
    public void InsertAfterDeleteMinStillSortsOnPriority()
    {
        // Arrange
        PriorityQueue<string> queue = new();
        queue.Insert("Anna", 3);
        queue.Insert("Bob", 1);
        queue.DeleteMin(); // Bob

        // Act
        queue.Insert("Chris", 2);
        queue.Insert("Dana", 4);

        // Assert
        Assert.Equal(["Chris", "Anna", "Dana"], DeleteAll(queue, 3));
    }

    [Fact]
    public void NewQueueIsEmpty()
    {
        // Arrange
        PriorityQueue<string> queue = new();

        // Assert
        Assert.True(queue.IsEmpty());
    }

    [Fact]
    public void IsEmptyOnlyAfterTheLastValueIsDeleted()
    {
        // Arrange
        PriorityQueue<string> queue = new();
        queue.Insert("Anna", 1);
        queue.Insert("Bob", 2);
        Assert.False(queue.IsEmpty());

        // Act
        queue.DeleteMin(); // Anna
        bool emptyWithOneLeft = queue.IsEmpty();
        queue.DeleteMin(); // Bob
        bool emptyWithNoneLeft = queue.IsEmpty();

        // Assert
        Assert.False(emptyWithOneLeft);
        Assert.True(emptyWithNoneLeft);
    }

    [Fact]
    public void ThrowsWhenTheQueueIsEmpty()
    {
        // Arrange
        PriorityQueue<string> queue = new();

        // Assert
        Assert.Throws<InvalidOperationException>(() => queue.FindMin());
        Assert.Throws<InvalidOperationException>(() => queue.DeleteMin());
    }

    [Fact]
    public void CanBeUsedAgainAfterItBecameEmpty()
    {
        // Arrange
        PriorityQueue<string> queue = new();
        queue.Insert("Anna", 1);
        queue.DeleteMin();
        Assert.Throws<InvalidOperationException>(() => queue.FindMin());

        // Act
        queue.Insert("Bob", 2);

        // Assert
        Assert.Equal("Bob", queue.DeleteMin());
        Assert.Throws<InvalidOperationException>(() => queue.DeleteMin());
    }

    [Fact]
    public void SortsManyValuesWithRandomPriorities()
    {
        // Arrange
        Random random = new(42);
        PriorityQueue<int> queue = new();
        int[] priorities = new int[1_000];

        for (int i = 0; i < priorities.Length; i++)
        {
            priorities[i] = random.Next(100); // many values share a priority
            queue.Insert(i, priorities[i]);
        }

        // Act
        List<int> values = DeleteAll(queue, priorities.Length);

        // Assert
        // OrderBy also keeps the original order when priorities are the same
        Assert.Equal(Enumerable.Range(0, priorities.Length).OrderBy(i => priorities[i]), values);
    }

    private static List<T> DeleteAll<T>(PriorityQueue<T> queue, int count)
    {
        List<T> values = [];

        for (int i = 0; i < count; i++)
        {
            values.Add(queue.DeleteMin());
        }

        // nothing is left behind
        Assert.Throws<InvalidOperationException>(() => queue.FindMin());

        return values;
    }
}
