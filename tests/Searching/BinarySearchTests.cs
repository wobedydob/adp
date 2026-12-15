using System;
using System.Collections.Generic;
using Adp.Searching;
using Xunit.Abstractions;

namespace Adp.Tests.Searching;

public class BinarySearchTests
{
    private readonly ITestOutputHelper output;

    public BinarySearchTests(ITestOutputHelper output)
    {
        this.output = output;
    }

    [Fact]
    public void ReturnsIndexOfTarget()
    {
        // Arrange
        int[] array = [1, 3, 5, 7, 9, 11];
        int target = 9;

        // Act
        int index = Search(array, target);

        // Assert
        Assert.Equal(4, index);
    }

    [Theory]
    [InlineData(new[] { 1, 3, 5, 7, 9 })]
    [InlineData(new[] { 1, 3, 5, 7, 9, 11 })]
    public void FindsEveryElement(int[] array)
    {
        for (int expected = 0; expected < array.Length; expected++)
        {
            // Act
            int index = Search(array, array[expected]);

            // Assert
            Assert.Equal(expected, index);
        }
    }

    [Theory]
    [InlineData(0)] // smaller than every element
    [InlineData(4)] // falls between two elements
    [InlineData(10)] // larger than every element
    public void ReturnsMinusOneWhenTargetIsMissing(int target)
    {
        // Arrange
        int[] array = [1, 3, 5, 7, 9];

        // Act
        int index = Search(array, target);

        // Assert
        Assert.Equal(-1, index);
    }

    [Fact]
    public void ReturnsMinusOneForEmptyArray()
    {
        // Arrange
        int[] array = [];

        // Act
        int index = Search(array, 1);

        // Assert
        Assert.Equal(-1, index);
    }

    [Theory]
    [InlineData(5, 0)]
    [InlineData(4, -1)]
    [InlineData(6, -1)]
    public void HandlesSingleElement(int target, int expected)
    {
        // Arrange
        int[] array = [5];

        // Act
        int index = Search(array, target);

        // Assert
        Assert.Equal(expected, index);
    }

    [Theory]
    [InlineData("apple", 0)]
    [InlineData("cherry", 2)]
    [InlineData("orange", 4)]
    public void ReturnsIndexOfText(string target, int expected)
    {
        // Arrange
        string[] array = ["apple", "banana", "cherry", "grape", "orange"];

        // Act
        int index = Search(array, target);

        // Assert
        Assert.Equal(expected, index);
    }

    [Theory]
    [InlineData("aardvark")] // before every element
    [InlineData("blueberry")] // falls between two elements
    [InlineData("zucchini")] // after every element
    [InlineData("Cherry")] // upper and lower case are different text
    public void ReturnsMinusOneWhenTextIsMissing(string target)
    {
        // Arrange
        string[] array = ["apple", "banana", "cherry", "grape", "orange"];

        // Act
        int index = Search(array, target);

        // Assert
        Assert.Equal(-1, index);
    }

    [Fact]
    public void FindsTextWithMixedCaseAfterArraySort()
    {
        // Arrange
        string[] array = ["banana", "Cherry", "apple"];
        Array.Sort(array); // same order as CompareTo, unlike StringComparer.Ordinal

        // Act
        int index = Search(array, "Cherry");

        // Assert
        Assert.Equal("Cherry", array[index]);
    }

    [Fact]
    public void LogsEveryStep()
    {
        // Arrange
        int[] array = [1, 3, 5, 7, 9, 11];
        List<string> steps = [];

        // Act
        BinarySearch.Search(array, 7, steps.Add);

        // Assert
        Assert.Equal(
            [
                "left 0, right 5, middle 2, value 5",
                "left 3, right 5, middle 4, value 9",
                "left 3, right 3, middle 3, value 7",
            ],
            steps);
    }

    // Writes the steps to the output of the test that is running.
    private int Search<T>(T[] array, T target) where T : IComparable<T>
    {
        output.WriteLine($"search {target} in [{string.Join(", ", array)}]");
        int index = BinarySearch.Search(array, target, output.WriteLine);
        output.WriteLine($"result {index}");

        return index;
    }
}
