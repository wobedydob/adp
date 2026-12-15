using Adp.Searching;

namespace Adp.Tests.Searching;

public class BinarySearchTests
{
    [Fact]
    public void ReturnsIndexOfTarget()
    {
        // Arrange
        int[] array = [1, 3, 5, 7, 9, 11];
        int target = 9;

        // Act
        int index = BinarySearch.Search(array, target);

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
            int index = BinarySearch.Search(array, array[expected]);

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
        int index = BinarySearch.Search(array, target);

        // Assert
        Assert.Equal(-1, index);
    }

    [Fact]
    public void ReturnsMinusOneForEmptyArray()
    {
        // Arrange
        int[] array = [];

        // Act
        int index = BinarySearch.Search(array, 1);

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
        int index = BinarySearch.Search(array, target);

        // Assert
        Assert.Equal(expected, index);
    }
}
