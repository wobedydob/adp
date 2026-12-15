using System;

namespace Adp.Searching;

public static class BinarySearch
{
    public static int Search(int[] array, int target)
    {
        int left = 0;
        int right = array.Length - 1;

        while (left <= right) { 
            int middle = (left + right) / 2;
            int value = array[middle];

            // for benchmark
            // Console.WriteLine($"left {left}, right {right}, middle {middle}, value {value}");

            if (value == target)
            {
                // found the target
                return middle;
            }

            if (value < target) {
                // move right
                left = middle + 1;
                // right side remains
            }

            if (value > target) {
                // move left
                right = middle - 1;
                // left remains
            }
        }

        return -1;
    }
}
