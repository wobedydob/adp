using System;

namespace Adp.Searching;

public static class BinarySearch
{

    // Big O:
    // best: O(1) value = target directly
    // worst: O(log n) value = target at final iteration or target is not in the array
    //
    // execution time from BinarySearchBenchmark

    // Binary search, nanoseconds per search
    // fastest of 10 rounds, 1,000,000 searches per round
    //        size   max steps   best case       found not found
    //       1,000          10         0.9        46.8        55.6
    //      10,000          14         0.9        66.3        72.6
    //     100,000          17         0.9        89.0        97.1
    //   1,000,000          20         0.9       137.3       142.4
    //  10,000,000          24         0.9       303.9       311.0
    public static int Search<T>(T[] array, T target, Action<string>? log = null) where T : IComparable<T>
    {
        int left = 0;
        int right = array.Length - 1;

        // IMPROVEMENT: first check if the target is not greater than the last value in the list
        //if (array[right].CompareTo(target) < 0) 
        //{
        //    return -1;
        //}

        while (left <= right) { 
            int middle = (left + right) / 2;
            T value = array[middle];

            // for tests: only when a log is given, printing would ruin the benchmark
            log?.Invoke($"left {left}, right {right}, middle {middle}, value {value}");

            if (value.CompareTo(target) == 0)
            {
                // found the target
                return middle;
            }

            if (value.CompareTo(target) < 0) {
                // move right
                left = middle + 1;
                // right side remains
            }

            if (value.CompareTo(target) > 0) {
                // move left
                right = middle - 1;
                // left remains
            }
        }

        return -1;
    }
}
