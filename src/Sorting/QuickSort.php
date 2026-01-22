<?php

namespace Wuppo\ADP\Sorting;

/**
 * Quick Sort implementatie
 *
 * Type-onafhankelijk sorteeralgoritme dat gebruik maakt van divide-and-conquer strategie.
 * In-place sorting met partitioning.
 *
 * Time Complexity:
 * - Best case:    O(n log n) - balanced partitions
 * - Average case: O(n log n)
 * - Worst case:   O(n²) - already sorted array with bad pivot selection
 *
 * Space Complexity: O(log n) - recursion stack in average case, O(n) in worst case
 *
 * Eigenschappen:
 * - Niet stable (kan volgorde van gelijke elementen veranderen)
 * - In-place (gebruikt weinig extra geheugen)
 * - Vaak sneller dan merge sort in practice (betere cache locality)
 * - Worst case kan slecht zijn bij verkeerde pivot keuze
 *
 * Performance karakteristieken:
 * - Gemiddeld snelste praktische sorteeralgoritme
 * - In-place (minder geheugen dan merge sort)
 * - Goede cache locality (werkt op zelfde array)
 * - Worst case O(n²) bij slecht gekozen pivot
 */
class QuickSort
{
    /**
     * Sort een array met quick sort algoritme
     *
     * @param array $array De te sorteren array
     * @param callable|null $comparator Optional comparator functie (a, b) -> int
     *                                  Return < 0 als a < b, 0 als a == b, > 0 als a > b
     *                                  Default: natural ordering voor numbers/strings
     * @return array De gesorteerde array
     */
    public static function sort(array $array, ?callable $comparator = null): array
    {
        // Gebruik default comparator als geen custom comparator gegeven
        if ($comparator === null) {
            $comparator = function ($a, $b) {
                if ($a < $b) return -1;
                if ($a > $b) return 1;
                return 0;
            };
        }

        $size = count($array);
        if ($size <= 1) {
            return $array;
        }

        // Re-index array to ensure numeric keys from 0
        $array = array_values($array);

        self::quickSort($array, 0, $size - 1, $comparator);
        return $array;
    }

    /**
     * Recursieve quick sort implementatie
     *
     * @param array &$array De array (by reference voor in-place sorting)
     * @param int $low Laagste index
     * @param int $high Hoogste index
     * @param callable $comparator Comparator functie
     * @return void
     */
    private static function quickSort(array &$array, int $low, int $high, callable $comparator): void
    {
        if ($low < $high) {
            // Partition de array en krijg pivot index
            $pivotIndex = self::partition($array, $low, $high, $comparator);

            // Recursief sort de twee partities
            self::quickSort($array, $low, $pivotIndex - 1, $comparator);
            self::quickSort($array, $pivotIndex + 1, $high, $comparator);
        }
    }

    /**
     * Partition de array rond een pivot element
     *
     * Dit is de critical hotspot voor performance.
     * Optimalisatie: Random pivot selection
     * - Vermijdt O(n²) worst case bij gesorteerde data
     * - Kiest random element als pivot
     *
     * Andere mogelijke optimalisaties:
     * - Median-of-three pivot selection (complexer maar iets beter)
     * - Three-way partitioning voor arrays met veel duplicates
     * - Insertion sort voor kleine subarrays (< 10 elementen)
     *
     * Huidige implementatie: Lomuto partition scheme met random pivot
     *
     * @param array &$array De array
     * @param int $low Laagste index
     * @param int $high Hoogste index
     * @param callable $comparator Comparator functie
     * @return int Index van de pivot na partitioning
     */
    private static function partition(array &$array, int $low, int $high, callable $comparator): int
    {
        // Random pivot selectie om worst case te vermijden
        $randomIndex = mt_rand($low, $high);
        self::swap($array, $randomIndex, $high);

        $pivot = $array[$high];
        $i = $low - 1;

        // Partition: zet alle elementen < pivot links, >= pivot rechts
        for ($j = $low; $j < $high; $j++) {
            if ($comparator($array[$j], $pivot) < 0) {
                $i++;
                self::swap($array, $i, $j);
            }
        }

        // Zet pivot op de juiste positie
        $i++;
        self::swap($array, $i, $high);

        return $i;
    }

    /**
     * Swap twee elementen in een array
     *
     * @param array &$array De array
     * @param int $i Eerste index
     * @param int $j Tweede index
     * @return void
     */
    private static function swap(array &$array, int $i, int $j): void
    {
        $temp = $array[$i];
        $array[$i] = $array[$j];
        $array[$j] = $temp;
    }

    /**
     * Check of een array gesorteerd is
     *
     * @param array $array De te checken array
     * @param callable|null $comparator Optional comparator
     * @return bool True als gesorteerd
     */
    public static function isSorted(array $array, ?callable $comparator = null): bool
    {
        if ($comparator === null) {
            $comparator = function ($a, $b) {
                if ($a < $b) return -1;
                if ($a > $b) return 1;
                return 0;
            };
        }

        for ($i = 0; $i < count($array) - 1; $i++) {
            if ($comparator($array[$i], $array[$i + 1]) > 0) {
                return false;
            }
        }

        return true;
    }
}
